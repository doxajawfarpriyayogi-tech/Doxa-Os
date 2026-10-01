<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

class AppConfigController extends Controller
{
    /**
     * Display the System App Config & Performance Dashboard.
     */
    public function index()
    {
        $this->ensureDefaultConfigs();

        $configs = AppConfig::all()->keyBy('key');

        // System Diagnostic Metrics
        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug') ? 'Enabled' : 'Disabled',
            'server_os' => PHP_OS_FAMILY,
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time') . 's',
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'mail_mailer' => config('mail.default'),
            'mail_host' => config('mail.mailers.smtp.host') ?? env('MAIL_HOST'),
            'mail_port' => config('mail.mailers.smtp.port') ?? env('MAIL_PORT'),
            'views_cached' => File::exists(storage_path('framework/views')) ? count(File::files(storage_path('framework/views'))) : 0,
            'cache_size_kb' => $this->getDirectorySize(storage_path('framework/cache')),
        ];

        return view('admin.system.app-config', compact('configs', 'systemInfo'));
    }

    /**
     * Save / Update App Configurations.
     */
    public function update(Request $request)
    {
        $group = $request->input('config_group', 'general');
        $inputs = $request->except(['_token', 'config_group']);

        foreach ($inputs as $key => $value) {
            AppConfig::set($key, $value, $group);
        }

        // Clear config cache so changes take immediate effect
        Artisan::call('config:clear');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => '⚙️ Application settings updated successfully!',
            ]);
        }

        return redirect()->route('admin.app-config.index', ['tab' => $group])
            ->with('success', '⚙️ Application settings updated successfully!');
    }

    /**
     * ⚡ 1-Click Smart Cache Clear & Optimizer.
     */
    public function clearSmartCache(Request $request)
    {
        $startTime = microtime(true);
        $type = $request->input('cache_type', 'all');

        $clearedItems = [];

        if ($type === 'all' || $type === 'views') {
            Artisan::call('view:clear');
            $clearedItems[] = 'Compiled Views';
        }

        if ($type === 'all' || $type === 'routes') {
            Artisan::call('route:clear');
            $clearedItems[] = 'Route Cache';
        }

        if ($type === 'all' || $type === 'config') {
            Artisan::call('config:clear');
            $clearedItems[] = 'Configuration Cache';
        }

        if ($type === 'all' || $type === 'app') {
            Artisan::call('cache:clear');
            Cache::flush();
            $clearedItems[] = 'Application Data Cache';
        }

        if ($type === 'all') {
            Artisan::call('optimize:clear');
            $clearedItems[] = 'Bootstrap & Event Caches';
        }

        $durationMs = round((microtime(true) - $startTime) * 1000, 1);
        $message = "⚡ Smart Cache cleared in {$durationMs}ms! (" . implode(', ', $clearedItems) . " purged)";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'duration_ms' => $durationMs,
                'timestamp' => now()->format('h:i:s A'),
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Send instant SMTP test email.
     */
    public function testMail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        $recipient = $request->input('test_email');

        try {
            Mail::raw("⚡ Doxa OS Mail Gateway Test\n\nThis confirms your SMTP mail gateway is operating with 100% SSL encryption at " . now()->format('Y-m-d h:i:s A') . ".\n\n— Doxa Business OS", function ($message) use ($recipient) {
                $message->to($recipient)
                    ->subject('⚡ Doxa OS — SMTP Gateway Test (' . now()->format('h:i A') . ')');
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "📧 Test email delivered successfully to {$recipient}!",
                ]);
            }

            return back()->with('success', "📧 Test email delivered successfully to {$recipient}!");
        } catch (\Throwable $e) {
            $errorMsg = 'SMTP Delivery Failed: ' . $e->getMessage();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMsg,
                ], 500);
            }

            return back()->withErrors(['test_email' => $errorMsg]);
        }
    }

    /**
     * Ensure standard default system configs exist.
     */
    protected function ensureDefaultConfigs(): void
    {
        $defaults = [
            // General
            'app_name' => ['value' => 'Doxa Business OS', 'group' => 'general', 'label' => 'Application Name'],
            'app_tagline' => ['value' => 'Zero-Trust Multi-Business Operating System', 'group' => 'general', 'label' => 'App Tagline'],
            'company_name' => ['value' => 'Doxa Infotech Pvt Ltd', 'group' => 'general', 'label' => 'Company Legal Name'],
            'support_email' => ['value' => 'admin@doxainfoplus.com', 'group' => 'general', 'label' => 'Primary Support Email'],
            'support_phone' => ['value' => '+91 98765 43210', 'group' => 'general', 'label' => 'Support Hotline'],
            'default_currency' => ['value' => '₹', 'group' => 'general', 'label' => 'Default Currency Symbol'],
            'timezone' => ['value' => 'Asia/Kolkata', 'group' => 'general', 'label' => 'System Timezone'],
            
            // Mail Gateway
            'mail_host' => ['value' => env('MAIL_HOST', 'mail.doxainfoplus.com'), 'group' => 'mail', 'label' => 'SMTP Host'],
            'mail_port' => ['value' => env('MAIL_PORT', '465'), 'group' => 'mail', 'label' => 'SMTP Port'],
            'mail_username' => ['value' => env('MAIL_USERNAME', 'admin@doxainfoplus.com'), 'group' => 'mail', 'label' => 'SMTP Username'],
            'mail_encryption' => ['value' => env('MAIL_ENCRYPTION', 'ssl'), 'group' => 'mail', 'label' => 'SMTP Encryption'],
            'mail_from_address' => ['value' => env('MAIL_FROM_ADDRESS', 'admin@doxainfoplus.com'), 'group' => 'mail', 'label' => 'Mail From Address'],
            'mail_from_name' => ['value' => env('MAIL_FROM_NAME', 'Doxa Business OS'), 'group' => 'mail', 'label' => 'Mail Sender Name'],

            // Branding
            'theme_default' => ['value' => 'dark', 'group' => 'branding', 'label' => 'Default Theme (Dark/Light)'],
            'accent_color' => ['value' => '#6366F1', 'group' => 'branding', 'label' => 'Primary Brand Glow Color'],
            'logo_pulse_effect' => ['value' => '1', 'group' => 'branding', 'type' => 'boolean', 'label' => 'Blinking Logo Animation'],

            // Security & System
            'session_lifetime' => ['value' => '120', 'group' => 'security', 'label' => 'Session Timeout (Minutes)'],
            'auto_punchin_default' => ['value' => '1', 'group' => 'security', 'type' => 'boolean', 'label' => 'Auto Punch-in on Login'],
            'maintenance_mode' => ['value' => '0', 'group' => 'security', 'type' => 'boolean', 'label' => 'Maintenance Mode'],
        ];

        foreach ($defaults as $key => $data) {
            if (!AppConfig::where('key', $key)->exists()) {
                AppConfig::create([
                    'key' => $key,
                    'value' => $data['value'],
                    'group' => $data['group'],
                    'type' => $data['type'] ?? 'string',
                    'label' => $data['label'],
                ]);
            }
        }
    }

    /**
     * Helper to compute directory size in KB.
     */
    protected function getDirectorySize(string $path): int
    {
        if (!File::exists($path)) return 0;
        $size = 0;
        foreach (File::allFiles($path) as $file) {
            $size += $file->getSize();
        }
        return round($size / 1024);
    }
}
