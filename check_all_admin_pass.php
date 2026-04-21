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

    echo "=== CHECKING ALL ADMINS FOR DEFAULT PASS ===\n";
    $diagScript = <<<'PHP'
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$admins = DB::table('users')
    ->whereIn('role_id', [1, 5])
    ->select('full_name', 'email', 'password')
    ->get();

foreach ($admins as $admin) {
    $isDefault = Hash::check('123456', $admin->password);
    echo "User: " . str_pad($admin->full_name, 25) . " | Email: " . str_pad($admin->email, 35) . " | Default Pass: " . ($isDefault ? "YES" : "NO") . "\n";
}
PHP;

    $sftp->put($remotBase . 'check_all_admins.php', $diagScript);
    echo $sftp->exec("cd " . $remotBase . " && php check_all_admins.php");
    $sftp->exec("rm " . $remotBase . "check_all_admins.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
