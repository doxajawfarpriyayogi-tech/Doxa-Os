using System;
using System.Diagnostics;
using System.Drawing;
using System.IO;
using System.Reflection;
using System.Windows.Forms;

namespace DoxaOS.Installer
{
    public class SetupForm : Form
    {
        private ProgressBar progressBar;
        private Label lblStatus;
        private Button btnInstall;
        private Button btnCancel;
        private CheckBox chkDesktopShortcut;
        private CheckBox chkStartMenuShortcut;
        private CheckBox chkLaunchNow;
        private Panel panelHeader;
        private Panel panelBody;
        private Panel panelFooter;
        private Label lblTitle;
        private Label lblSubtitle;
        private bool isFinished = false;

        public SetupForm()
        {
            InitializeComponent();
        }

        private void InitializeComponent()
        {
            this.Text = "DOXA OS Setup";
            this.Size = new Size(520, 390);
            this.StartPosition = FormStartPosition.CenterScreen;
            this.FormBorderStyle = FormBorderStyle.FixedDialog;
            this.MaximizeBox = false;
            this.MinimizeBox = false;
            this.BackColor = Color.FromArgb(248, 250, 252);
            this.Font = new Font("Segoe UI", 9F, FontStyle.Regular, GraphicsUnit.Point);

            try
            {
                using (Stream s = Assembly.GetExecutingAssembly().GetManifestResourceStream("DoxaAppIcon"))
                {
                    if (s != null) this.Icon = new Icon(s);
                }
            }
            catch { }

            // Header Panel
            panelHeader = new Panel();
            panelHeader.Dock = DockStyle.Top;
            panelHeader.Height = 85;
            panelHeader.BackColor = Color.FromArgb(79, 70, 229); // Modern Indigo
            this.Controls.Add(panelHeader);

            lblTitle = new Label();
            lblTitle.Text = "DOXA OS — Setup Wizard";
            lblTitle.Font = new Font("Segoe UI", 14F, FontStyle.Bold);
            lblTitle.ForeColor = Color.White;
            lblTitle.Location = new Point(24, 18);
            lblTitle.AutoSize = true;
            panelHeader.Controls.Add(lblTitle);

            lblSubtitle = new Label();
            lblSubtitle.Text = "Enterprise Multi-Business Operating System for Windows";
            lblSubtitle.Font = new Font("Segoe UI", 9.5F);
            lblSubtitle.ForeColor = Color.FromArgb(224, 231, 255);
            lblSubtitle.Location = new Point(25, 48);
            lblSubtitle.AutoSize = true;
            panelHeader.Controls.Add(lblSubtitle);

            // Footer Panel
            panelFooter = new Panel();
            panelFooter.Dock = DockStyle.Bottom;
            panelFooter.Height = 60;
            panelFooter.BackColor = Color.FromArgb(241, 245, 249);
            this.Controls.Add(panelFooter);

            btnCancel = new Button();
            btnCancel.Text = "Cancel";
            btnCancel.Size = new Size(95, 34);
            btnCancel.Location = new Point(395, 13);
            btnCancel.BackColor = Color.White;
            btnCancel.ForeColor = Color.FromArgb(71, 85, 105);
            btnCancel.FlatStyle = FlatStyle.Flat;
            btnCancel.FlatAppearance.BorderColor = Color.FromArgb(203, 213, 225);
            btnCancel.Click += (s, e) => { if (isFinished) Application.Exit(); else this.Close(); };
            panelFooter.Controls.Add(btnCancel);

            btnInstall = new Button();
            btnInstall.Text = "Install Now";
            btnInstall.Size = new Size(115, 34);
            btnInstall.Location = new Point(270, 13);
            btnInstall.BackColor = Color.FromArgb(79, 70, 229);
            btnInstall.ForeColor = Color.White;
            btnInstall.FlatStyle = FlatStyle.Flat;
            btnInstall.FlatAppearance.BorderSize = 0;
            btnInstall.Font = new Font("Segoe UI", 9F, FontStyle.Bold);
            btnInstall.Click += BtnInstall_Click;
            panelFooter.Controls.Add(btnInstall);

            // Body Panel
            panelBody = new Panel();
            panelBody.Dock = DockStyle.Fill;
            panelBody.Padding = new Padding(24, 18, 24, 18);
            this.Controls.Add(panelBody);

            lblStatus = new Label();
            lblStatus.Text = "This wizard will install DOXA OS onto your computer.\nClick 'Install Now' to begin.";
            lblStatus.Location = new Point(24, 20);
            lblStatus.Size = new Size(460, 45);
            lblStatus.Font = new Font("Segoe UI", 9.5F);
            lblStatus.ForeColor = Color.FromArgb(30, 41, 59);
            panelBody.Controls.Add(lblStatus);

            chkDesktopShortcut = new CheckBox();
            chkDesktopShortcut.Text = "Create a Desktop shortcut";
            chkDesktopShortcut.Checked = true;
            chkDesktopShortcut.Location = new Point(28, 75);
            chkDesktopShortcut.AutoSize = true;
            chkDesktopShortcut.ForeColor = Color.FromArgb(51, 65, 85);
            panelBody.Controls.Add(chkDesktopShortcut);

            chkStartMenuShortcut = new CheckBox();
            chkStartMenuShortcut.Text = "Create a Start Menu shortcut";
            chkStartMenuShortcut.Checked = true;
            chkStartMenuShortcut.Location = new Point(28, 105);
            chkStartMenuShortcut.AutoSize = true;
            chkStartMenuShortcut.ForeColor = Color.FromArgb(51, 65, 85);
            panelBody.Controls.Add(chkStartMenuShortcut);

            chkLaunchNow = new CheckBox();
            chkLaunchNow.Text = "Launch DOXA OS immediately after install";
            chkLaunchNow.Checked = true;
            chkLaunchNow.Location = new Point(28, 135);
            chkLaunchNow.AutoSize = true;
            chkLaunchNow.ForeColor = Color.FromArgb(51, 65, 85);
            panelBody.Controls.Add(chkLaunchNow);

            progressBar = new ProgressBar();
            progressBar.Location = new Point(28, 175);
            progressBar.Size = new Size(450, 22);
            progressBar.Visible = false;
            panelBody.Controls.Add(progressBar);
        }

        private void BtnInstall_Click(object sender, EventArgs e)
        {
            if (isFinished)
            {
                if (chkLaunchNow.Checked)
                {
                    string targetExe = Path.Combine(Environment.GetFolderPath(Environment.SpecialFolder.LocalApplicationData), @"DoxaOS\DoxaOS.exe");
                    if (File.Exists(targetExe))
                    {
                        Process.Start(targetExe);
                    }
                }
                Application.Exit();
                return;
            }

            btnInstall.Enabled = false;
            btnCancel.Enabled = false;
            progressBar.Visible = true;
            progressBar.Value = 20;
            lblStatus.Text = "Installing DOXA OS application files...";

            Timer t = new Timer();
            t.Interval = 200;
            int step = 0;
            t.Tick += (s, ev) =>
            {
                step++;
                if (step == 2)
                {
                    progressBar.Value = 50;
                    PerformInstallation();
                }
                else if (step == 4)
                {
                    progressBar.Value = 100;
                    t.Stop();
                    CompleteInstallation();
                }
            };
            t.Start();
        }

        private void PerformInstallation()
        {
            try
            {
                string installDir = Path.Combine(Environment.GetFolderPath(Environment.SpecialFolder.LocalApplicationData), "DoxaOS");
                if (!Directory.Exists(installDir))
                {
                    Directory.CreateDirectory(installDir);
                }

                string exePath = Path.Combine(installDir, "DoxaOS.exe");
                string icoPath = Path.Combine(installDir, "DoxaOS.ico");

                // Extract DoxaOS.exe
                using (Stream src = Assembly.GetExecutingAssembly().GetManifestResourceStream("DoxaAppExe"))
                using (FileStream dst = new FileStream(exePath, FileMode.Create, FileAccess.Write))
                {
                    if (src != null) src.CopyTo(dst);
                }

                // Extract DoxaOS.ico
                using (Stream src = Assembly.GetExecutingAssembly().GetManifestResourceStream("DoxaAppIcon"))
                using (FileStream dst = new FileStream(icoPath, FileMode.Create, FileAccess.Write))
                {
                    if (src != null) src.CopyTo(dst);
                }

                // Create Desktop Shortcut
                if (chkDesktopShortcut.Checked)
                {
                    string desktop = Environment.GetFolderPath(Environment.SpecialFolder.DesktopDirectory);
                    string lnk = Path.Combine(desktop, "DOXA OS.lnk");
                    CreateWindowsShortcut(lnk, exePath, icoPath, installDir);
                }

                // Create Start Menu Shortcut
                if (chkStartMenuShortcut.Checked)
                {
                    string startMenu = Path.Combine(Environment.GetFolderPath(Environment.SpecialFolder.StartMenu), "Programs");
                    string lnk = Path.Combine(startMenu, "DOXA OS.lnk");
                    CreateWindowsShortcut(lnk, exePath, icoPath, installDir);
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show("Error during installation: " + ex.Message, "DOXA OS Setup Error", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private void CompleteInstallation()
        {
            isFinished = true;
            lblTitle.Text = "Installation Completed!";
            lblSubtitle.Text = "DOXA OS is now installed and ready to use.";
            panelHeader.BackColor = Color.FromArgb(16, 185, 129); // Emerald Green
            lblStatus.Text = "DOXA OS has been successfully installed on your computer.\nClick 'Finish' to exit setup and start the application.";
            lblStatus.ForeColor = Color.FromArgb(5, 150, 105);
            progressBar.Visible = false;

            chkDesktopShortcut.Visible = false;
            chkStartMenuShortcut.Visible = false;
            chkLaunchNow.Location = new Point(28, 90);

            btnInstall.Text = "Finish";
            btnInstall.Enabled = true;
            btnInstall.BackColor = Color.FromArgb(16, 185, 129);
            btnCancel.Visible = false;
        }

        private static void CreateWindowsShortcut(string shortcutPath, string targetPath, string iconPath, string workingDir)
        {
            try
            {
                Type shellType = Type.GetTypeFromProgID("WScript.Shell");
                if (shellType != null)
                {
                    object shell = Activator.CreateInstance(shellType);
                    object shortcut = shellType.InvokeMember("CreateShortcut", BindingFlags.InvokeMethod, null, shell, new object[] { shortcutPath });
                    if (shortcut != null)
                    {
                        Type scType = shortcut.GetType();
                        scType.InvokeMember("TargetPath", BindingFlags.SetProperty, null, shortcut, new object[] { targetPath });
                        scType.InvokeMember("WorkingDirectory", BindingFlags.SetProperty, null, shortcut, new object[] { workingDir });
                        scType.InvokeMember("IconLocation", BindingFlags.SetProperty, null, shortcut, new object[] { iconPath + ",0" });
                        scType.InvokeMember("Description", BindingFlags.SetProperty, null, shortcut, new object[] { "DOXA OS — Enterprise Operating System" });
                        scType.InvokeMember("Save", BindingFlags.InvokeMethod, null, shortcut, null);
                    }
                }
            }
            catch { }
        }

        [STAThread]
        static void Main()
        {
            Application.EnableVisualStyles();
            Application.SetCompatibleTextRenderingDefault(false);
            Application.Run(new SetupForm());
        }
    }
}
