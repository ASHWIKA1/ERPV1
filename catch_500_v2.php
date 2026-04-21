<?php
/**
 * catch_500_v2.php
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

    $diagScript = <<<'PHP'
<?php
try {
    require 'vendor/autoload.php';
    $app = require_once 'bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    $view = view('backEnd.superAdmin.communicate.index', [
        'schools' => collect(),
        'schoolGroups' => collect(),
        'sentMessages' => collect()
    ])->render();
    echo "VIEW_OK";

} catch (\ReflectionException $e) {
    echo "REFLECTION_ERROR: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine() . "\n";
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine() . "\n";
}
PHP;

    $sftp->put($remotBase . 'catch_error_v2.php', $diagScript);
    echo "Running catch_error_v2.php on server...\n";
    $result = $sftp->exec("cd {$remotBase} && php catch_error_v2.php 2>&1");
    echo "RESULT:\n" . $result . "\n";
    $sftp->exec("rm {$remotBase}catch_error_v2.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
