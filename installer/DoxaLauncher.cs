using System;
using System.Diagnostics;
using System.Drawing;
using System.IO;
using System.Net.Sockets;
using System.Reflection;
using System.Threading;
using System.Windows.Forms;

namespace DoxaOS.Launcher
{
    public class DoxaLauncherContext : ApplicationContext
    {
        private const int WebPort = 45678;
        private const int DbPort = 3307;
        private const string AppUrl = "http://127.0.0.1:45678/";

        private NotifyIcon trayIcon;
        private ContextMenuStrip trayMenu;
        private Process phpProcess;
        private Process mysqlProcess;
        private string baseDir;

        public DoxaLauncherContext()
        {
            baseDir = AppDomain.CurrentDomain.BaseDirectory.TrimEnd('\\');

            InitializeTray();

            Thread startupThread = new Thread(RunStartupSequence);
            startupThread.IsBackground = true;
            startupThread.Start();
        }

        private void InitializeTray()
        {
            trayMenu = new ContextMenuStrip();
            trayMenu.Items.Add("Open DOXA OS", null, (s, e) => LaunchBrowser());
            trayMenu.Items.Add("Restart Services", null, (s, e) => RestartServices());
            trayMenu.Items.Add(new ToolStripSeparator());
            trayMenu.Items.Add("Exit DOXA OS", null, (s, e) => ExitApplication());

            trayIcon = new NotifyIcon();
            trayIcon.Text = "DOXA OS — Running";
            trayIcon.ContextMenuStrip = trayMenu;
            trayIcon.Visible = true;

            // Load Icon
            try
            {
                string icoPath = Path.Combine(baseDir, "DoxaOS.ico");
                if (File.Exists(icoPath))
                {
                    trayIcon.Icon = new Icon(icoPath);
                }
                else
                {
                    using (Stream s = Assembly.GetExecutingAssembly().GetManifestResourceStream("DoxaAppIcon"))
                    {
                        if (s != null) trayIcon.Icon = new Icon(s);
                        else trayIcon.Icon = SystemIcons.Application;
                    }
                }
            }
            catch
            {
                trayIcon.Icon = SystemIcons.Application;
            }

            trayIcon.DoubleClick += (s, e) => LaunchBrowser();
        }

        private void RunStartupSequence()
        {
            try
            {
                // 1. Ensure MySQL is running on port 3307
                StartMysqlServer();

                // 2. Ensure PHP is running on port 45678
                StartPhpServer();

                // 3. Launch Chrome or Edge in App Mode
                LaunchBrowser();
            }
            catch (Exception ex)
            {
                MessageBox.Show("DOXA OS Startup error: " + ex.Message, "DOXA OS", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private bool IsPortListening(int port)
        {
            try
            {
                using (TcpClient client = new TcpClient())
                {
                    IAsyncResult result = client.BeginConnect("127.0.0.1", port, null, null);
                    bool success = result.AsyncWaitHandle.WaitOne(500);
                    if (success)
                    {
                        client.EndConnect(result);
                        return true;
                    }
                    return false;
                }
            }
            catch
            {
                return false;
            }
        }

        private void StartMysqlServer()
        {
            if (IsPortListening(DbPort)) return;

            string mysqlExe = Path.Combine(baseDir, @"engine\mysql\bin\mysqld.exe");
            string myIni = Path.Combine(baseDir, @"engine\mysql\my.ini");
            string dataDir = Path.Combine(baseDir, @"engine\mysql\data");
            string baseMysqlDir = Path.Combine(baseDir, @"engine\mysql");

            if (!File.Exists(mysqlExe))
            {
                // Fallback to system MySQL if exists on port 3306
                if (IsPortListening(3306)) return;
                return;
            }

            ProcessStartInfo psi = new ProcessStartInfo();
            psi.FileName = mysqlExe;
            psi.Arguments = string.Format(
                "--no-defaults --defaults-file=\"{0}\" --datadir=\"{1}\" --basedir=\"{2}\" --port={3} --bind-address=127.0.0.1 --innodb_buffer_pool_size=24M --skip-name-resolve",
                myIni, dataDir, baseMysqlDir, DbPort
            );
            psi.WorkingDirectory = baseMysqlDir;
            psi.UseShellExecute = false;
            psi.CreateNoWindow = true;
            psi.WindowStyle = ProcessWindowStyle.Hidden;

            mysqlProcess = Process.Start(psi);

            // Wait up to 8 seconds for MySQL to respond
            for (int i = 0; i < 16; i++)
            {
                Thread.Sleep(500);
                if (IsPortListening(DbPort)) break;
            }
        }

        private void StartPhpServer()
        {
            if (IsPortListening(WebPort)) return;

            string phpExe = Path.Combine(baseDir, @"engine\php\php-win.exe");
            if (!File.Exists(phpExe))
            {
                phpExe = Path.Combine(baseDir, @"engine\php\php.exe");
            }

            string appDir = Path.Combine(baseDir, "app");
            string router = Path.Combine(appDir, @"vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php");

            if (!File.Exists(phpExe) || !Directory.Exists(appDir))
            {
                MessageBox.Show("Required engine files not found in:\n" + baseDir, "DOXA OS", MessageBoxButtons.OK, MessageBoxIcon.Error);
                return;
            }

            ProcessStartInfo psi = new ProcessStartInfo();
            psi.FileName = phpExe;
            psi.Arguments = string.Format("-S 127.0.0.1:{0} \"{1}\"", WebPort, router);
            psi.WorkingDirectory = appDir;
            psi.UseShellExecute = false;
            psi.CreateNoWindow = true;
            psi.WindowStyle = ProcessWindowStyle.Hidden;

            phpProcess = Process.Start(psi);

            // Wait up to 6 seconds for PHP to respond
            for (int i = 0; i < 12; i++)
            {
                Thread.Sleep(500);
                if (IsPortListening(WebPort)) break;
            }
        }

        private void LaunchBrowser()
        {
            string browserPath = FindBrowser();

            if (!string.IsNullOrEmpty(browserPath))
            {
                ProcessStartInfo psi = new ProcessStartInfo();
                psi.FileName = browserPath;
                psi.Arguments = string.Format("--app=\"{0}\" --window-size=1366,820", AppUrl);
                psi.UseShellExecute = false;
                Process.Start(psi);
            }
            else
            {
                Process.Start(new ProcessStartInfo(AppUrl) { UseShellExecute = true });
            }
        }

        private static string FindBrowser()
        {
            string[] paths = new string[]
            {
                Environment.GetFolderPath(Environment.SpecialFolder.LocalApplicationData) + @"\Google\Chrome\Application\chrome.exe",
                @"C:\Program Files\Google\Chrome\Application\chrome.exe",
                @"C:\Program Files (x86)\Google\Chrome\Application\chrome.exe",
                @"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe",
                @"C:\Program Files\Microsoft\Edge\Application\msedge.exe",
                Environment.GetFolderPath(Environment.SpecialFolder.LocalApplicationData) + @"\Microsoft\Edge\Application\msedge.exe",
                Environment.GetFolderPath(Environment.SpecialFolder.LocalApplicationData) + @"\BraveSoftware\Brave-Browser\Application\brave.exe",
                @"C:\Program Files\BraveSoftware\Brave-Browser\Application\brave.exe"
            };

            foreach (string p in paths)
            {
                if (File.Exists(p)) return p;
            }

            return null;
        }

        private void RestartServices()
        {
            StopProcesses();
            Thread.Sleep(1000);
            RunStartupSequence();
        }

        private void StopProcesses()
        {
            try
            {
                if (phpProcess != null && !phpProcess.HasExited)
                {
                    phpProcess.Kill();
                }
            }
            catch { }

            try
            {
                if (mysqlProcess != null && !mysqlProcess.HasExited)
                {
                    mysqlProcess.Kill();
                }
            }
            catch { }
        }

        private void ExitApplication()
        {
            StopProcesses();
            if (trayIcon != null)
            {
                trayIcon.Visible = false;
                trayIcon.Dispose();
            }
            Application.Exit();
        }
    }

    static class Program
    {
        [STAThread]
        static void Main()
        {
            Application.EnableVisualStyles();
            Application.SetCompatibleTextRenderingDefault(false);
            Application.Run(new DoxaLauncherContext());
        }
    }
}
