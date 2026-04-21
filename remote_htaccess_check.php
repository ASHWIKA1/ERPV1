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

    echo "=== REMOTE .htaccess ===\n";
    if ($sftp->file_exists($remotBase . '.htaccess')) {
        echo $sftp->get($remotBase . '.htaccess');
    } else {
        echo ".htaccess MISSING\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
