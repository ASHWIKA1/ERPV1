<?php
require __DIR__ . '/erp/vendor/autoload.php';
use phpseclib3\Net\SFTP;

$host       = '193.202.45.164';
$port       = 65002;
$username   = 'u841409365';
$password   = 'Eash@2005';
$remotBase  = 'domains/test-technoprint.online/public_html/';

try {
    $sftp = new SFTP($host, $port);
    if (!$sftp->login($username, $password)) {
        die("LOGIN FAILED");
    }

    echo "=== REMOTE PUBLIC_HTML DIRECTORIES ===\n";
    $files = $sftp->nlist($remotBase);
    foreach ($files as $file) {
        $stat = $sftp->stat($remotBase . $file);
        if ($stat['type'] == 1) { // 1 is directory in phpseclib3? Wait, let's just use is_dir logic
             echo "Dir: $file\n";
             // Check if it has a .env
             if ($sftp->file_exists($remotBase . $file . '/.env')) {
                 echo "  -> has .env\n";
             }
        }
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
