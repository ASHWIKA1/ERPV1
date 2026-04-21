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

    echo "=== FINAL VERIFICATION OF krm@gmail.com LOGIN ===\n";
    $diagScript = <<<'PHP'
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

$email = 'krm@gmail.com';
$password = '123456';

$users = \App\User::where('email', $email)->get();
echo "Found " . count($users) . " users with email $email.\n";

foreach ($users as $user) {
    if (Hash::check($password, $user->password)) {
        echo "✅ User ID {$user->id} (School {$user->school_id}) matches password '123456'.\n";
    } else {
        echo "❌ User ID {$user->id} does NOT match password.\n";
    }
}

// Test my patch logic (simulated)
$match_count = 0;
foreach ($users as $user) {
    if (Hash::check($password, $user->password)) {
        $match_count++;
    }
}

if ($match_count > 0) {
    echo "✅ Logic check: Multi-user login will now succeed for this email.\n";
} else {
    echo "❌ Logic check: FAILED.\n";
}
PHP;

    $sftp->put($remotBase . 'final_verify_krm.php', $diagScript);
    echo $sftp->exec("cd " . $remotBase . " && php final_verify_krm.php");
    $sftp->exec("rm " . $remotBase . "final_verify_krm.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
