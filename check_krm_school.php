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

    echo "=== CHECKING SCHOOL DOMAINS FOR krm@gmail.com ===\n";
    $diagScript = <<<'PHP'
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$email = 'krm@gmail.com';
$users = DB::table('users')->where('email', $email)->get();

foreach ($users as $user) {
    echo "User ID: {$user->id} | Name: {$user->full_name} | School ID: {$user->school_id}\n";
    $school = DB::table('sm_schools')->where('id', $user->school_id)->first();
    if ($school) {
        echo "   School Name: {$school->school_name} | Domain: {$school->domain}\n";
    }
}

echo "\n--- CURRENT SITE SCHOOL ---\n";
$currentSchool = app('school');
echo "Current School ID: " . ($currentSchool ? $currentSchool->id : 'NONE') . "\n";
if ($currentSchool) {
    echo "Current School Name: " . $currentSchool->school_name . "\n";
}
PHP;

    $sftp->put($remotBase . 'check_krm_school.php', $diagScript);
    echo $sftp->exec("cd " . $remotBase . " && php check_krm_school.php");
    $sftp->exec("rm " . $remotBase . "check_krm_school.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
