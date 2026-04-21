<?php
require __DIR__ . '/erp/vendor/autoload.php';
use phpseclib3\Net\SFTP;

$host       = '193.202.45.164';
$port       = 65002;
$username   = 'u841409365';
$password   = 'Eash@2005';

try {
    $sftp = new SFTP($host, $port);
    if (!$sftp->login($username, $password)) {
        die("LOGIN FAILED");
    }

    echo "=== LISTING DATABASES ===\n";
    echo $sftp->exec("mysql -h 127.0.0.1 -u u841409365 -p'Eash@2005' -e 'SHOW DATABASES'");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
