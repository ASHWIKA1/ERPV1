<?php
/**
 * emergency_log_check.php
 */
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

    echo "=== RECENT PRODUCTION ERRORS ===\n";
    echo $sftp->exec("tail -n 100 " . $remotBase . "storage/logs/laravel.log") . "\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
