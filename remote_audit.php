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

    echo "=== REMOTE DIRECTORY LISTING ===\n";
    $files = $sftp->nlist($remotBase);
    foreach ($files as $file) {
        $stat = $sftp->stat($remotBase . $file);
        $mode = decoct($stat['mode'] & 0777);
        $size = $stat['size'] ?? 0;
        echo str_pad($file, 30) . " | Mode: $mode | Size: $size\n";
    }

    echo "\n=== CHECKING .env ===\n";
    if ($sftp->file_exists($remotBase . '.env')) {
        echo ".env exists\n";
        $env = $sftp->get($remotBase . '.env');
        if (preg_match('/APP_DEBUG=(.*)/', $env, $matches)) {
            echo "APP_DEBUG: " . $matches[1] . "\n";
        }
        if (preg_match('/DB_HOST=(.*)/', $env, $matches)) {
            echo "DB_HOST: " . $matches[1] . "\n";
        }
    } else {
        echo ".env MISSING\n";
    }

    echo "\n=== CHECKING index.php ===\n";
    if ($sftp->file_exists($remotBase . 'index.php')) {
        echo "index.php exists\n";
    } else {
        echo "index.php MISSING\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
