<?php
/**
 * catch_500.php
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
    
    // Try to resolve the controller
    $controller = app()->make(App\Http\Controllers\SuperAdmin\Communicate\CommunicateController::class);
    echo "✅ Controller resolved successfully.\n";
    
    // Try to render the view
    $currentAdmin = App\Models\SuperAdmin::first();
    $schools = App\SmSchool::take(1)->get();
    $schoolGroups = App\Models\SchoolGroup::take(1)->get();
    $sentMessages = App\Models\SuperAdminAuditLog::take(1)->get();
    
    $view = view('backEnd.superAdmin.communicate.index', compact('schools', 'schoolGroups', 'sentMessages'))->render();
    echo "✅ View rendered successfully.\n";

} catch (\Throwable $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " on line " . $e->getLine() . "\n";
    echo "Stack Trace:\n" . $e->getTraceAsString() . "\n";
}
PHP;

    $sftp->put($remotBase . 'catch_error.php', $diagScript);
    echo "Running catch_error.php on server...\n";
    echo $sftp->exec("cd {$remotBase} && php catch_error.php 2>&1");
    $sftp->exec("rm {$remotBase}catch_error.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
