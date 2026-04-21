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

    echo "=== CHECKING ADMIN PASSWORD HASHS ===\n";
    $diagScript = <<<'PHP'
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$email = 'principal_krm@technosprint.online';
$user = DB::table('users')->where('email', $email)->first();

if ($user) {
    echo "User: {$user->full_name}\n";
    echo "Hash: {$user->password}\n";
    if (Hash::check('123456', $user->password)) {
        echo "Password matches '123456'\n";
    } else {
        echo "Password DOES NOT match '123456'\n";
    }
} else {
    echo "User not found: $email\n";
}

// Check vkv@gmail.com too
$email2 = 'vkv@gmail.com';
$user2 = DB::table('users')->where('email', $email2)->first();
if ($user2) {
     echo "\nUser: {$user2->full_name}\n";
     if (Hash::check('123456', $user2->password)) {
        echo "Password matches '123456'\n";
    } else {
        echo "Password DOES NOT match '123456'\n";
    }
}
PHP;

    $sftp->put($remotBase . 'check_pass.php', $diagScript);
    echo $sftp->exec("cd " . $remotBase . " && php check_pass.php");
    $sftp->exec("rm " . $remotBase . "check_pass.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
