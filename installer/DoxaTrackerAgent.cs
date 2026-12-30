using System;
using System.Drawing;
using System.IO;
using System.Net;
using System.Runtime.InteropServices;
using System.Security.Cryptography;
using System.Text;
using System.Text.RegularExpressions;
using System.Windows.Forms;
using Microsoft.Win32;

namespace DoxaOS.TrackerAgent
{
    public class LoginForm : Form
    {
        private readonly TextBox txtUrl;
        private readonly TextBox txtEmail;
        private readonly TextBox txtPassword;
        private readonly Button btnLogin;
        private readonly Label lblStatus;

        public string ApiBaseUrl { get; private set; }
        public string SanctumToken { get; private set; }

        public LoginForm(string defaultBaseUrl)
        {
            Text = "DoxaOS Laptop Attendance Setup";
            Size = new Size(420, 290);
            FormBorderStyle = FormBorderStyle.FixedDialog;
            MaximizeBox = false;
            StartPosition = FormStartPosition.CenterScreen;

            Controls.Add(new Label { Text = "DoxaOS Server URL:", Left = 20, Top = 20, Width = 360 });
            txtUrl = new TextBox { Left = 20, Top = 42, Width = 360, Text = defaultBaseUrl };
            Controls.Add(txtUrl);

            Controls.Add(new Label { Text = "Work Email or Mobile:", Left = 20, Top = 78, Width = 360 });
            txtEmail = new TextBox { Left = 20, Top = 100, Width = 360 };
            Controls.Add(txtEmail);

            Controls.Add(new Label { Text = "Password:", Left = 20, Top = 136, Width = 360 });
            txtPassword = new TextBox { Left = 20, Top = 158, Width = 360, UseSystemPasswordChar = true };
            Controls.Add(txtPassword);

            lblStatus = new Label { Left = 20, Top = 190, Width = 360, ForeColor = Color.DarkRed };
            Controls.Add(lblStatus);

            btnLogin = new Button { Text = "Sign In & Enable Auto-Tracking", Left = 20, Top = 215, Width = 360, Height = 32 };
            btnLogin.Click += OnLoginClick;
            Controls.Add(btnLogin);
            AcceptButton = btnLogin;
        }

        private void OnLoginClick(object sender, EventArgs e)
        {
            string baseUrl = txtUrl.Text.Trim().TrimEnd('/');
            string login = txtEmail.Text.Trim();
            string password = txtPassword.Text;

            if (string.IsNullOrEmpty(baseUrl) || string.IsNullOrEmpty(login) || string.IsNullOrEmpty(password))
            {
                lblStatus.Text = "Please fill in Server URL, Email/Phone, and Password.";
                return;
            }

            btnLogin.Enabled = false;
            lblStatus.ForeColor = Color.DimGray;
            lblStatus.Text = "Signing in...";

            try
            {
                ServicePointManager.SecurityProtocol = SecurityProtocolType.Tls12;
                var req = (HttpWebRequest)WebRequest.Create(baseUrl + "/api/v1/auth/login");
                req.Method = "POST";
                req.ContentType = "application/json";
                req.Accept = "application/json";
                req.Timeout = 10000;

                string payload = "{\"email\":\"" + Escape(login)
                    + "\",\"login\":\"" + Escape(login)
                    + "\",\"password\":\"" + Escape(password) + "\"}";

                byte[] bytes = Encoding.UTF8.GetBytes(payload);
                using (var s = req.GetRequestStream()) s.Write(bytes, 0, bytes.Length);

                using (var resp = (HttpWebResponse)req.GetResponse())
                using (var reader = new StreamReader(resp.GetResponseStream()))
                {
                    string body = reader.ReadToEnd();
                    Match m = Regex.Match(body, "\"token\"\\s*:\\s*\"([^\"]+)\"");
                    if (!m.Success)
                    {
                        m = Regex.Match(body, "\"access_token\"\\s*:\\s*\"([^\"]+)\"");
                    }

                    if (!m.Success)
                    {
                        lblStatus.ForeColor = Color.DarkRed;
                        lblStatus.Text = "Login succeeded but no API token returned.";
                        btnLogin.Enabled = true;
                        return;
                    }

                    ApiBaseUrl = baseUrl;
                    SanctumToken = m.Groups[1].Value;
                    DialogResult = DialogResult.OK;
                    Close();
                }
            }
            catch (Exception ex)
            {
                lblStatus.ForeColor = Color.DarkRed;
                lblStatus.Text = "Login failed: " + ex.Message;
                btnLogin.Enabled = true;
            }
        }

        private static string Escape(string s) =>
            (s ?? "").Replace("\\", "\\\\").Replace("\"", "\\\"");
    }

    public class TrackerContext : ApplicationContext
    {
        private const int HeartbeatMs = 30000;     // 30 seconds
        private const int IdleThresholdSec = 180;  // 3 minutes

        private readonly string apiAttendanceBase;
        private readonly string token;
        private readonly Timer heartbeatTimer;
        private readonly NotifyIcon trayIcon;
        private bool isLocked = false;

        [StructLayout(LayoutKind.Sequential)]
        private struct LASTINPUTINFO
        {
            public uint cbSize;
            public uint dwTime;
        }

        [DllImport("user32.dll")]
        private static extern bool GetLastInputInfo(ref LASTINPUTINFO plii);

        [DllImport("user32.dll")]
        private static extern IntPtr GetForegroundWindow();

        [DllImport("user32.dll", CharSet = CharSet.Unicode)]
        private static extern int GetWindowText(IntPtr hWnd, StringBuilder text, int count);

        public TrackerContext(string serverBaseUrl, string bearerToken)
        {
            ServicePointManager.SecurityProtocol = SecurityProtocolType.Tls12;
            apiAttendanceBase = serverBaseUrl.TrimEnd('/') + "/api/v1/staff/attendance";
            token = bearerToken;

            trayIcon = new NotifyIcon
            {
                Icon = SystemIcons.Application,
                Text = "DoxaOS Attendance Tracker (Online)",
                Visible = true,
                ContextMenuStrip = BuildMenu()
            };

            SystemEvents.SessionEnding += OnSessionEnding;
            SystemEvents.PowerModeChanged += OnPowerModeChanged;
            SystemEvents.SessionSwitch += OnSessionSwitch;

            // Fire Laptop ON immediately on startup
            PostJson(apiAttendanceBase + "/device-event",
                "{\"event\":\"laptop_on\",\"device_name\":\"" + Escape(Environment.MachineName) + "\"}");

            heartbeatTimer = new Timer { Interval = HeartbeatMs };
            heartbeatTimer.Tick += (s, e) => SendHeartbeat();
            heartbeatTimer.Start();
        }

        private void SendHeartbeat()
        {
            int idleSeconds = GetOsIdleSeconds();
            bool isActive = !isLocked && idleSeconds < IdleThresholdSec;
            string title = isLocked ? "Windows Locked" : GetActiveWindowTitle();

            string json = "{\"is_active\":" + (isActive ? "true" : "false")
                + ",\"window_title\":\"" + Escape(title) + "\""
                + ",\"source\":\"desktop_agent\"}";

            PostJson(apiAttendanceBase + "/heartbeat", json);
            trayIcon.Text = isActive ? "DoxaOS Tracker (Active)" : "DoxaOS Tracker (Idle)";
        }

        private void OnSessionEnding(object sender, SessionEndingEventArgs e)
        {
            PostJson(apiAttendanceBase + "/device-event",
                "{\"event\":\"laptop_off\",\"device_name\":\"" + Escape(Environment.MachineName) + "\"}");
        }

        private void OnPowerModeChanged(object sender, PowerModeChangedEventArgs e)
        {
            if (e.Mode == PowerModes.Suspend)
            {
                PostJson(apiAttendanceBase + "/device-event",
                    "{\"event\":\"sleep\",\"device_name\":\"" + Escape(Environment.MachineName) + "\"}");
            }
            else if (e.Mode == PowerModes.Resume)
            {
                PostJson(apiAttendanceBase + "/device-event",
                    "{\"event\":\"resume\",\"device_name\":\"" + Escape(Environment.MachineName) + "\"}");
            }
        }

        private void OnSessionSwitch(object sender, SessionSwitchEventArgs e)
        {
            if (e.Reason == SessionSwitchReason.SessionLock)
            {
                isLocked = true;
                PostJson(apiAttendanceBase + "/device-event", "{\"event\":\"lock\"}");
            }
            else if (e.Reason == SessionSwitchReason.SessionUnlock)
            {
                isLocked = false;
                PostJson(apiAttendanceBase + "/device-event", "{\"event\":\"unlock\"}");
            }
        }

        private static int GetOsIdleSeconds()
        {
            var info = new LASTINPUTINFO { cbSize = (uint)Marshal.SizeOf(typeof(LASTINPUTINFO)) };
            if (!GetLastInputInfo(ref info)) return 0;
            uint elapsedMs = unchecked((uint)Environment.TickCount - info.dwTime);
            return (int)(elapsedMs / 1000);
        }

        private static string GetActiveWindowTitle()
        {
            var sb = new StringBuilder(128);
            IntPtr hWnd = GetForegroundWindow();
            return (hWnd != IntPtr.Zero && GetWindowText(hWnd, sb, sb.Capacity) > 0)
                ? sb.ToString()
                : "Windows Desktop";
        }

        private void PostJson(string url, string json)
        {
            try
            {
                var req = (HttpWebRequest)WebRequest.Create(url);
                req.Method = "POST";
                req.ContentType = "application/json";
                req.Accept = "application/json";
                req.Timeout = 4000;
                req.Headers["Authorization"] = "Bearer " + token;

                byte[] data = Encoding.UTF8.GetBytes(json);
                using (var stream = req.GetRequestStream())
                    stream.Write(data, 0, data.Length);

                using (var resp = (HttpWebResponse)req.GetResponse()) { }
            }
            catch { }
        }

        private ContextMenuStrip BuildMenu()
        {
            var menu = new ContextMenuStrip();
            var statusItem = new ToolStripMenuItem("DoxaOS Laptop Tracker Active") { Enabled = false };
            var reloginItem = new ToolStripMenuItem("Switch Account / Re-login", null, (s, e) =>
            {
                string dir = GetConfigDir();
                if (File.Exists(Path.Combine(dir, "agent.tok"))) File.Delete(Path.Combine(dir, "agent.tok"));
                Application.Restart();
            });
            menu.Items.Add(statusItem);
            menu.Items.Add(new ToolStripSeparator());
            menu.Items.Add(reloginItem);
            return menu;
        }

        private static string Escape(string s) =>
            (s ?? "").Replace("\\", "\\\\").Replace("\"", "\\\"");

        private static string GetConfigDir()
        {
            string dir = Path.Combine(
                Environment.GetFolderPath(Environment.SpecialFolder.LocalApplicationData),
                "DoxaOS");
            Directory.CreateDirectory(dir);
            return dir;
        }

        private static void RegisterStartup(string exePath)
        {
            using (var key = Registry.CurrentUser.OpenSubKey(
                @"SOFTWARE\Microsoft\Windows\CurrentVersion\Run", true))
            {
                key?.SetValue("DoxaOSTrackerAgent", "\"" + exePath + "\"");
            }
        }

        [STAThread]
        public static void Main(string[] args)
        {
            Application.EnableVisualStyles();
            Application.SetCompatibleTextRenderingDefault(false);
            RegisterStartup(Application.ExecutablePath);

            string dir = GetConfigDir();
            string tokenFile = Path.Combine(dir, "agent.tok");
            string urlFile = Path.Combine(dir, "server.url");
            string defaultUrl = File.Exists(urlFile) ? File.ReadAllText(urlFile).Trim() : "http://127.0.0.1:8000";

            string serverUrl = defaultUrl;
            string bearerToken = null;

            if (File.Exists(tokenFile))
            {
                try
                {
                    byte[] enc = File.ReadAllBytes(tokenFile);
                    bearerToken = Encoding.UTF8.GetString(
                        ProtectedData.Unprotect(enc, null, DataProtectionScope.CurrentUser));
                }
                catch { bearerToken = null; }
            }

            if (string.IsNullOrEmpty(bearerToken))
            {
                using (var login = new LoginForm(defaultUrl))
                {
                    if (login.ShowDialog() != DialogResult.OK)
                        return;

                    serverUrl = login.ApiBaseUrl;
                    bearerToken = login.SanctumToken;

                    File.WriteAllText(urlFile, serverUrl);
                    byte[] enc = ProtectedData.Protect(
                        Encoding.UTF8.GetBytes(bearerToken), null, DataProtectionScope.CurrentUser);
                    File.WriteAllBytes(tokenFile, enc);
                }
            }

            Application.Run(new TrackerContext(serverUrl, bearerToken));
        }
    }
}
