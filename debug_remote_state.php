<?php
/**
 * debug_remote_state.php
 * Robust script to check the remote file content and user session context.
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

    echo "=== REMOTE FILE CONTENT CHECK ===\n";
    $controllerPath = $remotBase . 'app/Http/Controllers/SuperAdmin/Communicate/CommunicateController.php';
    $content = $sftp->get($controllerPath);
    
    if (strpos($content, '✓ Email sent successfully') !== false) {
        echo "✅ SUCCESS: The new code IS present on the server.\n";
    } else {
        echo "❌ FAILURE: The server is STILL running the old code at " . $controllerPath . "\n";
    }

    echo "\n=== FIRST 20 LINES OF FILE ===\n";
    $lines = explode("\n", $content);
    echo implode("\n", array_slice($lines, 0, 20)) . "\n";

    echo "\n=== CHECKING IF PUBLIC FOLDER IS DIFFERENT ===\n";
    echo $sftp->exec("ls -la " . $remotBase . "public/") . "\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
