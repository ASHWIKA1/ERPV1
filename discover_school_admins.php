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

    echo "=== DISCOVERING ROLES AND ADMINS ===\n";
    $diagScript = <<<'PHP'
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "--- ROLES ---\n";
$roles = DB::table('roles')->select('id', 'name')->get();
foreach ($roles as $role) {
    echo "ID: {$role->id} | Name: {$role->name}\n";
}

echo "\n--- SCHOOL ADMINS (Role 5 or Admin) ---\n";
$admins = DB::table('users')
    ->whereIn('role_id', [1, 5]) // Usually 1 is Super Admin, 5 is Admin
    ->select('id', 'full_name', 'email', 'role_id', 'school_id')
    ->get();

if ($admins->isEmpty()) {
    echo "No admins found.\n";
} else {
    foreach ($admins as $admin) {
        $roleName = DB::table('roles')->where('id', $admin->role_id)->value('name');
        echo "ID: {$admin->id} | Name: {$admin->full_name} | Email: {$admin->email} | Role: {$roleName} | School ID: {$admin->school_id}\n";
    }
}
PHP;

    $sftp->put($remotBase . 'check_school_admins.php', $diagScript);
    echo $sftp->exec("cd " . $remotBase . " && php check_school_admins.php");
    $sftp->exec("rm " . $remotBase . "check_school_admins.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
