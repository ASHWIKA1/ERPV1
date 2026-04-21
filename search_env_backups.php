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

    echo "=== SEARCHING FOR ENV BACKUPS ===\n";
    $files = $sftp->nlist($remotBase);
    foreach ($files as $file) {
        if (strpos($file, '.env') !== false && $file !== '.env') {
            echo "Found backup: $file\n";
            echo "--- Content ---\n";
            echo $sftp->get($remotBase . $file) . "\n";
        }
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
