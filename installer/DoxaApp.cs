using System;
using System.Diagnostics;
using System.IO;
using System.Net;
using System.Windows.Forms;

namespace DoxaOS
{
    static class Program
    {
        private const string LocalUrl = "http://localhost/Project/DoxaOs/";
        private const string CloudUrl = "https://layers-facial-likely-exhibitions.trycloudflare.com/Project/DoxaOs/";

        [STAThread]
        static void Main()
        {
            try
            {
                EnsureLocalServerRunning();
                string targetUrl = ResolveTargetUrl();
                LaunchDesktopApp(targetUrl);
            }
            catch (Exception ex)
            {
                MessageBox.Show("Could not launch DOXA OS: " + ex.Message, "DOXA OS", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private static bool IsLocalResponding()
        {
            try
            {
                HttpWebRequest req = (HttpWebRequest)WebRequest.Create(LocalUrl);
                req.Timeout = 1200;
                req.Method = "HEAD";
                using (HttpWebResponse res = (HttpWebResponse)req.GetResponse())
                {
                    return res.StatusCode == HttpStatusCode.OK || res.StatusCode == HttpStatusCode.Found;
                }
            }
            catch
            {
                return false;
            }
        }

        private static void EnsureLocalServerRunning()
        {
            if (IsLocalResponding()) return;

            try
            {
                // If XAMPP Apache is not running, attempt to start it
                if (File.Exists(@"C:\xampp\apache_start.bat") && Process.GetProcessesByName("httpd").Length == 0)
                {
                    ProcessStartInfo psi = new ProcessStartInfo(@"C:\xampp\apache_start.bat")
                    {
                        CreateNoWindow = true,
                        UseShellExecute = false,
                        WindowStyle = ProcessWindowStyle.Hidden
                    };
                    Process.Start(psi);
                }

                // If XAMPP MySQL is not running, attempt to start it
                if (File.Exists(@"C:\xampp\mysql_start.bat") && Process.GetProcessesByName("mysqld").Length == 0)
                {
                    ProcessStartInfo psi = new ProcessStartInfo(@"C:\xampp\mysql_start.bat")
                    {
                        CreateNoWindow = true,
                        UseShellExecute = false,
                        WindowStyle = ProcessWindowStyle.Hidden
                    };
                    Process.Start(psi);
                }

                // Wait up to 3 seconds for local server to respond
                for (int i = 0; i < 6; i++)
                {
                    System.Threading.Thread.Sleep(500);
                    if (IsLocalResponding()) break;
                }
            }
            catch
            {
                // Silently continue
            }
        }

        private static string ResolveTargetUrl()
        {
            if (IsLocalResponding())
            {
                return LocalUrl;
            }

            // Fallback check if CloudUrl responds
            try
            {
                HttpWebRequest req = (HttpWebRequest)WebRequest.Create(CloudUrl);
                req.Timeout = 1500;
                req.Method = "HEAD";
                using (HttpWebResponse res = (HttpWebResponse)req.GetResponse())
                {
                    if (res.StatusCode == HttpStatusCode.OK || res.StatusCode == HttpStatusCode.Found)
                    {
                        return CloudUrl;
                    }
                }
            }
            catch
            {
                // Cloud URL unavailable
            }

            return LocalUrl;
        }

        private static void LaunchDesktopApp(string url)
        {
            string browserPath = FindBrowser();

            if (!string.IsNullOrEmpty(browserPath))
            {
                ProcessStartInfo psi = new ProcessStartInfo();
                psi.FileName = browserPath;
                psi.Arguments = string.Format("--app=\"{0}\" --window-size=1366,820", url);
                psi.UseShellExecute = false;
                Process.Start(psi);
            }
            else
            {
                Process.Start(new ProcessStartInfo(url) { UseShellExecute = true });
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
    }
}
