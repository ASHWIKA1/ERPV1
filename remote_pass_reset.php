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

    echo "=== RESETTING PASSWORD FOR krm@gmail.com ===\n";
    $diagScript = <<<'PHP'
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$email = 'krm@gmail.com';
$newPass = Hash::make('123456');

$count = DB::table('users')->where('email', $email)->update(['password' => $newPass, 'active_status' => 1]);

echo "✅ Password reset for $count users with email $email.\n";
PHP;

    $sftp->put($remotBase . 'reset_krm_pass.php', $diagScript);
    echo $sftp->exec("cd " . $remotBase . " && php reset_krm_pass.php");
    $sftp->exec("rm " . $remotBase . "reset_krm_pass.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
