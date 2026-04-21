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

    echo "=== CHECKING BOOTSTRAP CACHE CONFIG ===\n";
    $configPath = $remotBase . 'bootstrap/cache/config.php';
    if ($sftp->file_exists($configPath)) {
        echo "config.php found in bootstrap/cache\n";
        $content = $sftp->get($configPath);
        // Extract DB_DATABASE, DB_USERNAME, DB_PASSWORD
        if (preg_match('/\'database\' => \'(u841409365_[^\']+)\'/', $content, $matches)) {
            echo "DB_DATABASE: " . $matches[1] . "\n";
        }
        if (preg_match('/\'username\' => \'(u841409365[^\']*)\'/', $content, $matches)) {
            echo "DB_USERNAME: " . $matches[1] . "\n";
        }
        if (preg_match('/\'password\' => \'([^\']+)\'/', $content, $matches)) {
             echo "DB_PASSWORD: " . $matches[1] . "\n";
        }
    } else {
        echo "config.php MISSING in bootstrap/cache\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
