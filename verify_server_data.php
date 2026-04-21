<?php
/**
 * verify_server_data.php
 * Verify SuperAdmin group assignments and check for recent errors.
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

    echo "=== CHECKING RECENT ERRORS IN LOG ===\n";
    echo $sftp->exec("tail -n 50 " . $remotBase . "storage/logs/laravel.log") . "\n";

    echo "\n=== CHECKING SUPERADMINS AND THEIR GROUPS ===\n";
    $diagScript = <<<'PHP'
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\SuperAdmin;
use App\Models\SchoolGroup;

$admins = SuperAdmin::whereNotNull('school_group_id')->get();
if ($admins->isEmpty()) {
    echo "No SuperAdmins have a school_group_id assigned.\n";
} else {
    foreach ($admins as $admin) {
        echo "Admin: {$admin->full_name} | Group ID: {$admin->school_group_id} | Group Name: " . ($admin->schoolGroup->name ?? 'Unknown') . "\n";
    }
}

$allAdmins = SuperAdmin::all();
echo "\nTotal SuperAdmins: " . $allAdmins->count() . "\n";
foreach ($allAdmins as $admin) {
    echo "- {$admin->full_name} (ID: {$admin->id}, Group: " . ($admin->school_group_id ?? 'NONE') . ")\n";
}
PHP;

    $sftp->put($remotBase . 'check_admins.php', $diagScript);
    echo $sftp->exec("cd " . $remotBase . " && php check_admins.php");
    $sftp->exec("rm " . $remotBase . "check_admins.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
