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

    echo "=== CLEARING SESSIONS AND CACHES ===\n";
    
    // Clear session files
    $sessionDir = $remotBase . 'storage/framework/sessions/';
    $files = $sftp->nlist($sessionDir);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..' && $file != '.gitignore') {
             $sftp->delete($sessionDir . $file);
        }
    }
    echo "✅ Session files cleared.\n";

    // Clear Laravel caches
    $commands = [
        "cd {$remotBase} && php artisan config:clear",
        "cd {$remotBase} && php artisan cache:clear",
        "cd {$remotBase} && php artisan view:clear",
        "cd {$remotBase} && php artisan route:clear"
    ];

    foreach ($commands as $cmd) {
        echo "Running: $cmd\n";
        echo $sftp->exec($cmd) . "\n";
    }

    echo "✅ All cleanup completed.\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
