<?php
/**
 * class_finder.php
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
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

function checkClass($className) {
    if (class_exists($className)) {
        $reflector = new ReflectionClass($className);
        echo "✅ $className found at: " . $reflector->getFileName() . "\n";
    } else {
        echo "❌ $className NOT FOUND\n";
    }
}

checkClass('App\Models\SchoolGroup');
checkClass('App\SchoolGroup');
checkClass('App\Models\SuperAdminAuditLog');
checkClass('App\SuperAdminAuditLog');
PHP;

    $sftp->put($remotBase . 'check_classes.php', $diagScript);
    echo $sftp->exec("cd {$remotBase} && php check_classes.php 2>&1");
    $sftp->exec("rm {$remotBase}check_classes.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
