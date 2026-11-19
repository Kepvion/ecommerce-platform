<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class AdminSettingsController extends Controller
{
    public function siteSettings()
    {
        return view('admin.settings.site');
    }

    public function updateSiteSettings(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_tagline' => 'nullable|string|max:255',
            'store_email' => 'required|email|max:255',
            'store_phone' => 'nullable|string|max:50',
            'store_address' => 'nullable|string|max:500',
            'currency_symbol' => 'required|string|max:10',
            'currency_code' => 'required|string|max:10',
        ]);

        foreach ($request->only([
            'store_name', 'store_tagline', 'store_email', 'store_phone',
            'store_address', 'currency_symbol', 'currency_code',
            'social_facebook', 'social_instagram', 'social_twitter'
        ]) as $key => $val) {
            Setting::set($key, $val, 'general');
        }

        return back()->with('success', 'Store settings updated successfully.');
    }

    public function siteManager()
    {
        return view('admin.settings.site-manager');
    }

    public function paymentSettings()
    {
        return view('admin.settings.payment');
    }

    public function updatePaymentSettings(Request $request)
    {
        $request->validate([
            'razorpay_key_id' => 'required|string',
            'razorpay_key_secret' => 'required|string',
            'razorpay_mode' => 'required|in:test,live',
        ]);

        Setting::set('razorpay_key_id', $request->input('razorpay_key_id'), 'payment');
        Setting::set('razorpay_key_secret', $request->input('razorpay_key_secret'), 'payment');
        Setting::set('razorpay_mode', $request->input('razorpay_mode'), 'payment');
        Setting::set('enable_cod', $request->boolean('enable_cod') ? '1' : '0', 'payment');

        return back()->with('success', 'Razorpay & Payment configuration updated.');
    }

    public function seoManager()
    {
        return view('admin.settings.seo');
    }

    public function updateSeoSettings(Request $request)
    {
        Setting::set('meta_title', $request->input('meta_title'), 'seo');
        Setting::set('meta_description', $request->input('meta_description'), 'seo');
        Setting::set('meta_keywords', $request->input('meta_keywords'), 'seo');

        return back()->with('success', 'SEO configuration saved.');
    }

    public function emailSettings()
    {
        return view('admin.settings.email');
    }

    public function updateEmailSettings(Request $request)
    {
        Setting::set('mail_host', $request->input('mail_host'), 'mail');
        Setting::set('mail_port', $request->input('mail_port'), 'mail');
        Setting::set('mail_username', $request->input('mail_username'), 'mail');
        Setting::set('mail_password', $request->input('mail_password'), 'mail');
        Setting::set('mail_from_address', $request->input('mail_from_address'), 'mail');
        Setting::set('mail_from_name', $request->input('mail_from_name'), 'mail');

        return back()->with('success', 'Email SMTP configuration saved.');
    }

    public function deliverySettings()
    {
        return view('admin.settings.delivery');
    }

    public function updateDeliverySettings(Request $request)
    {
        $request->validate([
            'shipping_fee' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'required|numeric|min:0',
        ]);

        Setting::set('shipping_fee', $request->input('shipping_fee'), 'delivery');
        Setting::set('free_shipping_threshold', $request->input('free_shipping_threshold'), 'delivery');
        Setting::set('estimated_delivery_days', $request->input('estimated_delivery_days', '3-5 business days'), 'delivery');

        return back()->with('success', 'Delivery charges and policies updated.');
    }

    public function backupRestore()
    {
        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $files = File::files($backupDir);
        $backups = [];
        foreach ($files as $f) {
            $backups[] = [
                'filename' => $f->getFilename(),
                'size' => round($f->getSize() / 1024, 2) . ' KB',
                'created_at' => date('Y-m-d H:i:s', $f->getMTime()),
            ];
        }

        return view('admin.settings.backup', compact('backups'));
    }

    public function generateBackup()
    {
        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $filename = 'backup_ecommerce_' . date('Y_m_d_His') . '.sql';
        $fullPath = $backupDir . '/' . $filename;

        $tables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $tableKey = "Tables_in_{$dbName}";

        $sql = "-- Antigravity Automated Database Backup\n-- Generated on: " . date('Y-m-d H:i:s') . "\n\n";

        foreach ($tables as $t) {
            $tableName = $t->$tableKey;
            $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
            $sql .= "\n-- Table structure for `{$tableName}`\n";
            $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
            $sql .= $createTable[0]->{'Create Table'} . ";\n\n";

            $rows = DB::table($tableName)->get();
            if ($rows->count() > 0) {
                $sql .= "-- Data for `{$tableName}`\n";
                foreach ($rows as $row) {
                    $rowArray = (array) $row;
                    $escaped = array_map(function($v) {
                        return $v === null ? 'NULL' : "'" . addslashes((string)$v) . "'";
                    }, $rowArray);
                    $sql .= "INSERT INTO `{$tableName}` (`" . implode('`, `', array_keys($rowArray)) . "`) VALUES (" . implode(', ', $escaped) . ");\n";
                }
                $sql .= "\n";
            }
        }

        File::put($fullPath, $sql);
        AuditLog::record('create_backup', 'settings', null, ['filename' => $filename]);

        return back()->with('success', "Database backup created: {$filename}");
    }

    public function downloadBackup(string $filename)
    {
        $fullPath = storage_path('app/backups/' . $filename);
        if (!File::exists($fullPath)) {
            return back()->with('error', 'Backup file not found.');
        }

        return response()->download($fullPath);
    }

    public function deleteBackup(string $filename)
    {
        $fullPath = storage_path('app/backups/' . $filename);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
        return back()->with('success', 'Backup file deleted.');
    }

    public function helpCenter()
    {
        return view('admin.settings.help');
    }
}
