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

    echo "=== RELAXING SESSION SETTINGS in .env ===\n";
    $envPath = $remotBase . '.env';
    $envContent = $sftp->get($envPath);
    
    if (!$envContent) {
        die("Could not read remote .env");
    }

    $replacements = [
        '/SESSION_SECURE_COOKIE=.*/' => 'SESSION_SECURE_COOKIE=false',
        '/SESSION_DOMAIN=.*/'        => 'SESSION_DOMAIN=null',
        '/SESSION_DRIVER=.*/'        => 'SESSION_DRIVER=file',
    ];

    $newEnv = $envContent;
    foreach ($replacements as $pattern => $replacement) {
        if (preg_match($pattern, $newEnv)) {
            $newEnv = preg_replace($pattern, $replacement, $newEnv);
        } else {
            // Append if not exists
            $key = explode('=', $replacement)[0];
            $newEnv .= "\n" . $replacement;
        }
    }

    if ($sftp->put($envPath, $newEnv)) {
        echo "✅ Remote .env updated (relaxed settings).\n";
    } else {
        echo "❌ Failed to update remote .env.\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
