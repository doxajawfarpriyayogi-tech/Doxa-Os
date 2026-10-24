using System;
using System.ComponentModel;
using System.Diagnostics;
using System.Drawing;
using System.IO;
using System.IO.Compression;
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
        private Button btnBrowse;
        private TextBox txtInstallPath;
        private Label lblInstallPath;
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
            this.Text = "DOXA OS Standalone Setup";
            this.Size = new Size(540, 440);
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
            lblTitle.Text = "DOXA OS — Standalone Installer";
            lblTitle.Font = new Font("Segoe UI", 14F, FontStyle.Bold);
            lblTitle.ForeColor = Color.White;
            lblTitle.Location = new Point(24, 18);
            lblTitle.AutoSize = true;
            panelHeader.Controls.Add(lblTitle);

            lblSubtitle = new Label();
            lblSubtitle.Text = "Self-contained Enterprise OS with embedded PHP & Database";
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
            btnCancel.Location = new Point(415, 13);
            btnCancel.BackColor = Color.White;
            btnCancel.ForeColor = Color.FromArgb(71, 85, 105);
            btnCancel.FlatStyle = FlatStyle.Flat;
            btnCancel.FlatAppearance.BorderColor = Color.FromArgb(203, 213, 225);
            btnCancel.Click += (s, e) => { if (isFinished) Application.Exit(); else this.Close(); };
            panelFooter.Controls.Add(btnCancel);

            btnInstall = new Button();
            btnInstall.Text = "Install Now";
            btnInstall.Size = new Size(115, 34);
            btnInstall.Location = new Point(290, 13);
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
            lblStatus.Text = "This wizard will install DOXA OS (all software files, views, and database)\nonto this computer. Choose install location and click 'Install Now'.";
            lblStatus.Location = new Point(24, 15);
            lblStatus.Size = new Size(480, 40);
            lblStatus.Font = new Font("Segoe UI", 9.5F);
            lblStatus.ForeColor = Color.FromArgb(30, 41, 59);
            panelBody.Controls.Add(lblStatus);

            // Destination path
            lblInstallPath = new Label();
            lblInstallPath.Text = "Installation Folder:";
            lblInstallPath.Location = new Point(25, 65);
            lblInstallPath.AutoSize = true;
            lblInstallPath.Font = new Font("Segoe UI", 9F, FontStyle.Bold);
            lblInstallPath.ForeColor = Color.FromArgb(51, 65, 85);
            panelBody.Controls.Add(lblInstallPath);

            txtInstallPath = new TextBox();
            txtInstallPath.Text = @"C:\DoxaOS";
            txtInstallPath.Location = new Point(28, 88);
            txtInstallPath.Size = new Size(380, 26);
            panelBody.Controls.Add(txtInstallPath);

            btnBrowse = new Button();
            btnBrowse.Text = "Browse...";
            btnBrowse.Location = new Point(415, 86);
            btnBrowse.Size = new Size(85, 28);
            btnBrowse.BackColor = Color.White;
            btnBrowse.FlatStyle = FlatStyle.Flat;
            btnBrowse.FlatAppearance.BorderColor = Color.FromArgb(203, 213, 225);
            btnBrowse.Click += (s, e) =>
            {
                using (FolderBrowserDialog fbd = new FolderBrowserDialog())
                {
                    fbd.Description = "Select Installation Folder for DOXA OS";
                    if (fbd.ShowDialog() == DialogResult.OK)
                    {
                        txtInstallPath.Text = fbd.SelectedPath;
                    }
                }
            };
            panelBody.Controls.Add(btnBrowse);

            chkDesktopShortcut = new CheckBox();
            chkDesktopShortcut.Text = "Create a Desktop shortcut (Recommended)";
            chkDesktopShortcut.Checked = true;
            chkDesktopShortcut.Location = new Point(28, 130);
            chkDesktopShortcut.AutoSize = true;
            chkDesktopShortcut.ForeColor = Color.FromArgb(51, 65, 85);
            panelBody.Controls.Add(chkDesktopShortcut);

            chkStartMenuShortcut = new CheckBox();
            chkStartMenuShortcut.Text = "Create a Start Menu shortcut";
            chkStartMenuShortcut.Checked = true;
            chkStartMenuShortcut.Location = new Point(28, 155);
            chkStartMenuShortcut.AutoSize = true;
            chkStartMenuShortcut.ForeColor = Color.FromArgb(51, 65, 85);
            panelBody.Controls.Add(chkStartMenuShortcut);

            chkLaunchNow = new CheckBox();
            chkLaunchNow.Text = "Launch DOXA OS immediately after install";
            chkLaunchNow.Checked = true;
            chkLaunchNow.Location = new Point(28, 180);
            chkLaunchNow.AutoSize = true;
            chkLaunchNow.ForeColor = Color.FromArgb(51, 65, 85);
            panelBody.Controls.Add(chkLaunchNow);

            progressBar = new ProgressBar();
            progressBar.Location = new Point(28, 220);
            progressBar.Size = new Size(472, 24);
            progressBar.Visible = false;
            panelBody.Controls.Add(progressBar);
        }

        private void BtnInstall_Click(object sender, EventArgs e)
        {
            if (isFinished)
            {
                if (chkLaunchNow.Checked)
                {
                    string targetExe = Path.Combine(txtInstallPath.Text.Trim(), "DoxaOS.exe");
                    if (File.Exists(targetExe))
                    {
                        Process.Start(targetExe);
                    }
                }
                Application.Exit();
                return;
            }

            string targetDir = txtInstallPath.Text.Trim();
            if (string.IsNullOrEmpty(targetDir))
            {
                MessageBox.Show("Please choose a valid install folder.", "DOXA OS Setup", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            btnInstall.Enabled = false;
            btnCancel.Enabled = false;
            btnBrowse.Enabled = false;
            txtInstallPath.Enabled = false;
            progressBar.Visible = true;
            progressBar.Value = 5;
            lblStatus.Text = "Extracting software files and embedded database... Please wait.";

            BackgroundWorker worker = new BackgroundWorker();
            worker.WorkerReportsProgress = true;
            worker.DoWork += (s, args) =>
            {
                PerformExtraction(targetDir, worker);
            };
            worker.ProgressChanged += (s, args) =>
            {
                progressBar.Value = Math.Min(100, Math.Max(0, args.ProgressPercentage));
                if (args.UserState != null)
                {
                    lblStatus.Text = args.UserState.ToString();
                }
            };
            worker.RunWorkerCompleted += (s, args) =>
            {
                if (args.Error != null)
                {
                    MessageBox.Show("Installation Error: " + args.Error.Message, "DOXA OS Setup Error", MessageBoxButtons.OK, MessageBoxIcon.Error);
                    btnInstall.Enabled = true;
                    btnCancel.Enabled = true;
                    lblStatus.Text = "Installation failed. " + args.Error.Message;
                }
                else
                {
                    CompleteInstallation();
                }
            };
            worker.RunWorkerAsync();
        }

        private void PerformExtraction(string targetDir, BackgroundWorker worker)
        {
            if (!Directory.Exists(targetDir))
            {
                Directory.CreateDirectory(targetDir);
            }

            // Look for embedded zip resource
            Stream zipStream = Assembly.GetExecutingAssembly().GetManifestResourceStream("DoxaPayload");
            if (zipStream == null)
            {
                // Fallback: Look for doxaos_payload.zip next to installer
                string adjacentZip = Path.Combine(AppDomain.CurrentDomain.BaseDirectory, "doxaos_payload.zip");
                if (File.Exists(adjacentZip))
                {
                    zipStream = new FileStream(adjacentZip, FileMode.Open, FileAccess.Read);
                }
                else
                {
                    throw new FileNotFoundException("Could not find DOXA OS payload package ('DoxaPayload' or 'doxaos_payload.zip').");
                }
            }

            using (zipStream)
            using (ZipArchive archive = new ZipArchive(zipStream, ZipArchiveMode.Read))
            {
                int total = archive.Entries.Count;
                int current = 0;

                foreach (ZipArchiveEntry entry in archive.Entries)
                {
                    current++;
                    string destinationPath = Path.GetFullPath(Path.Combine(targetDir, entry.FullName));

                    if (!destinationPath.StartsWith(Path.GetFullPath(targetDir), StringComparison.OrdinalIgnoreCase))
                    {
                        continue;
                    }

                    if (string.IsNullOrEmpty(entry.Name))
                    {
                        Directory.CreateDirectory(destinationPath);
                    }
                    else
                    {
                        string dir = Path.GetDirectoryName(destinationPath);
                        if (!string.IsNullOrEmpty(dir) && !Directory.Exists(dir))
                        {
                            Directory.CreateDirectory(dir);
                        }
                        entry.ExtractToFile(destinationPath, true);
                    }

                    int pct = (int)((current * 90.0) / total);
                    if (current % 15 == 0 || current == total)
                    {
                        worker.ReportProgress(pct, string.Format("Installing files... ({0}/{1})", current, total));
                    }
                }
            }

            worker.ReportProgress(95, "Creating Windows shortcuts...");

            string exePath = Path.Combine(targetDir, "DoxaOS.exe");
            string icoPath = Path.Combine(targetDir, "DoxaOS.ico");

            // Extract Icon if not already in payload
            if (!File.Exists(icoPath))
            {
                try
                {
                    using (Stream src = Assembly.GetExecutingAssembly().GetManifestResourceStream("DoxaAppIcon"))
                    using (FileStream dst = new FileStream(icoPath, FileMode.Create, FileAccess.Write))
                    {
                        if (src != null) src.CopyTo(dst);
                    }
                }
                catch { }
            }

            // Create Desktop Shortcut
            if (chkDesktopShortcut.Checked)
            {
                string desktop = Environment.GetFolderPath(Environment.SpecialFolder.DesktopDirectory);
                string lnk = Path.Combine(desktop, "DOXA OS.lnk");
                CreateWindowsShortcut(lnk, exePath, icoPath, targetDir);
            }

            // Create Start Menu Shortcut
            if (chkStartMenuShortcut.Checked)
            {
                string startMenu = Path.Combine(Environment.GetFolderPath(Environment.SpecialFolder.StartMenu), "Programs");
                string lnk = Path.Combine(startMenu, "DOXA OS.lnk");
                CreateWindowsShortcut(lnk, exePath, icoPath, targetDir);
            }

            worker.ReportProgress(100, "Installation complete!");
        }

        private void CompleteInstallation()
        {
            isFinished = true;
            lblTitle.Text = "Installation Completed!";
            lblSubtitle.Text = "DOXA OS has been successfully installed on this computer.";
            panelHeader.BackColor = Color.FromArgb(16, 185, 129); // Emerald Green
            lblStatus.Text = "DOXA OS is now installed and ready to use.\nClick 'Finish' to exit setup and start the application.";
            lblStatus.ForeColor = Color.FromArgb(5, 150, 105);
            progressBar.Visible = false;

            lblInstallPath.Visible = false;
            txtInstallPath.Visible = false;
            btnBrowse.Visible = false;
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
                        scType.InvokeMember("Description", BindingFlags.SetProperty, null, shortcut, new object[] { "DOXA OS — Standalone Enterprise System" });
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
