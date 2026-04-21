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

    echo "=== UPDATING REMOTE .env ===\n";
    $envPath = $remotBase . '.env';
    $envContent = $sftp->get($envPath);
    
    if (!$envContent) {
        die("Could not read remote .env");
    }

    $replacements = [
        '/DB_DATABASE=.*/' => 'DB_DATABASE=u841409365_erpv0',
        '/DB_USERNAME=.*/' => 'DB_USERNAME=u841409365_erpv0',
        '/DB_PASSWORD=.*/' => 'DB_PASSWORD=Eash@2005',
        '/APP_DEBUG=.*/'   => 'APP_DEBUG=false',
        '/APP_ENV=.*/'     => 'APP_ENV=Production',
    ];

    $newEnv = $envContent;
    foreach ($replacements as $pattern => $replacement) {
        $newEnv = preg_replace($pattern, $replacement, $newEnv);
    }

    if ($sftp->put($envPath, $newEnv)) {
        echo "✅ Remote .env updated successfully.\n";
    } else {
        echo "❌ Failed to update remote .env.\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
