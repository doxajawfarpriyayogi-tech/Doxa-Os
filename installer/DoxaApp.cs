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
                string targetUrl = ResolveTargetUrl();
                LaunchDesktopApp(targetUrl);
            }
            catch (Exception ex)
            {
                MessageBox.Show("Could not launch DOXA OS: " + ex.Message, "DOXA OS", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private static string ResolveTargetUrl()
        {
            // Fast check if local XAMPP Apache is responding
            try
            {
                HttpWebRequest req = (HttpWebRequest)WebRequest.Create(LocalUrl);
                req.Timeout = 1000;
                req.Method = "HEAD";
                using (HttpWebResponse res = (HttpWebResponse)req.GetResponse())
                {
                    if (res.StatusCode == HttpStatusCode.OK || res.StatusCode == HttpStatusCode.Found)
                    {
                        return LocalUrl;
                    }
                }
            }
            catch
            {
                // Local server not available; fallback to live Cloudflare URL
            }

            return CloudUrl;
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
