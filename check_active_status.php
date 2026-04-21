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

    echo "=== CHECKING SCHOOL AND USER ACTIVE STATUS ===\n";
    $diagScript = <<<'PHP'
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$email = 'admin@infixedu.com';
$user = DB::table('users')->where('email', $email)->first();

if ($user) {
    echo "User: {$user->full_name} | Active: {$user->active_status}\n";
    $school = DB::table('sm_schools')->where('id', $user->school_id)->first();
    if ($school) {
        echo "School: {$school->school_name} | Active: {$school->active_status}\n";
    } else {
        echo "School not found for ID: {$user->school_id}\n";
    }
} else {
    echo "User not found: $email\n";
}
PHP;

    $sftp->put($remotBase . 'check_active.php', $diagScript);
    echo $sftp->exec("cd " . $remotBase . " && php check_active.php");
    $sftp->exec("rm " . $remotBase . "check_active.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
