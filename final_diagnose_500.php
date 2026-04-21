<?php
/**
 * final_diagnose_500.php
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

    echo "=== CHECKING REMOTE BLADE FOR ROUTE NAMES ===\n";
    $bladePath = $remotBase . 'resources/views/backEnd/superAdmin/communicate/index.blade.php';
    $bladeContent = $sftp->get($bladePath);
    
    if (preg_match_all('/route\(\'([^\']+)\'\)/', $bladeContent, $matches)) {
        echo "Routes found in blade:\n";
        foreach ($matches[1] as $route) {
            echo " - $route\n";
        }
    } else {
        echo "No routes found in blade.\n";
    }

    echo "\n=== CHECKING REMOTE ROUTES FILE ===\n";
    $routePath = $remotBase . 'routes/superadmin.php';
    $routeContent = $sftp->get($routePath);
    if (preg_match_all('/name\(\'([^\']+)\'\)/', $routeContent, $matches)) {
        echo "Routes named in superadmin.php:\n";
        foreach ($matches[1] as $route) {
            if (strpos($route, 'communicate') !== false) {
                echo " - $route\n";
            }
        }
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
