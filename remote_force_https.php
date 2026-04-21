<?php
require __DIR__ . '/erp/vendor/autoload.php';
use phpseclib3\Net\SFTP;

$host       = '193.202.45.164';
$port       = 65002;
$username   = 'u841409365';
$password   = 'Eash@2005';
$remotBase  = 'domains/test-technoprint.online/public_html/erpv2/';

try {
    $sftp = new SFTP($host, $port);
    if (!$sftp->login($username, $password)) {
        die("LOGIN FAILED");
    }

    echo "=== MODIFYING AppServiceProvider.php to Force HTTPS ===\n";
    $path = $remotBase . 'app/Providers/AppServiceProvider.php';
    $content = $sftp->get($path);
    
    if (!$content) {
        die("Could not read AppServiceProvider.php");
    }

    // Add use statement if missing
    if (strpos($content, 'use Illuminate\Support\Facades\URL;') === false) {
        $content = str_replace('use Illuminate\Support\Facades\Storage;', "use Illuminate\Support\Facades\Storage;\nuse Illuminate\Support\Facades\URL;", $content);
    }

    // Insert URL::forceScheme('https') in boot()
    if (strpos($content, "URL::forceScheme('https');") === false) {
        $bootMatch = "/(public function boot\(\): \?bool\s*\{)/";
        $replacement = "$1\n        URL::forceScheme('https');";
        $content = preg_replace($bootMatch, $replacement, $content);
    }

    if ($sftp->put($path, $content)) {
        echo "✅ AppServiceProvider.php updated successfully.\n";
    } else {
        echo "❌ Failed to update AppServiceProvider.php.\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
