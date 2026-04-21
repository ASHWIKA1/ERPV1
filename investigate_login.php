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

    echo "=== CHECKING SESSION AND LICENSE STATUS ===\n";
    
    echo "Checking storage/framework/sessions directory...\n";
    $sessions = $sftp->nlist($remotBase . 'storage/framework/sessions');
    echo "Count: " . count($sessions) . " session files found.\n";

    echo "\nChecking spondonit helper for license bypass...\n";
    $helperPath = $remotBase . 'vendor/spondonit/service/helpers/helper.php';
    if ($sftp->file_exists($helperPath)) {
        $content = $sftp->get($helperPath);
        if (strpos($content, 'function isTestMode()') !== false) {
             echo "✅ License bypass (isTestMode) is PRESENT.\n";
        } else {
             echo "❌ License bypass is MISSING.\n";
        }
    } else {
        echo "Helper file missing? " . $helperPath . "\n";
    }

    echo "\nChecking .env for session settings...\n";
    $env = $sftp->get($remotBase . '.env');
    foreach (['SESSION_DRIVER', 'SESSION_SECURE_COOKIE', 'SESSION_DOMAIN', 'APP_URL'] as $key) {
        if (preg_match("/$key=(.*)/", $env, $matches)) {
            echo "$key: " . $matches[1] . "\n";
        }
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
