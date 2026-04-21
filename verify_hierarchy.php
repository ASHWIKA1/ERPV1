<?php
/**
 * verify_hierarchy.php
 * Verify school group matches for specific admins remotely.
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
use App\Models\SuperAdmin;
use App\SmSchool;

$adminId = 21; // fahima (KRM organization head)
$admin = SuperAdmin::find($adminId);
if(!$admin) { echo "Admin $adminId not found\n"; exit; }

$schools = SmSchool::where('school_group_id', $admin->school_group_id)->where('active_status', 1)->get();
echo "--- Results for {$admin->full_name} (Group: {$admin->school_group_id}) ---\n";
echo "Active schools found: " . $schools->count() . "\n";
foreach($schools as $s) {
    echo "- [ID: {$s->id}] Name: {$s->school_name} | Email: " . ($s->email ?: 'MISSING') . "\n";
}
PHP;

    $sftp->put($remotBase . 'hierarchy_test.php', $diagScript);
    echo $sftp->exec("cd {$remotBase} && php hierarchy_test.php");
    $sftp->exec("rm {$remotBase}hierarchy_test.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
