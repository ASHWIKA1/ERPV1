<?php
/**
 * communicate_fix_deploy.php
 * Pushes the communicate module fixes to production and clears caches.
 */
require __DIR__ . '/erp/vendor/autoload.php';


use phpseclib3\Net\SFTP;

$host       = '193.202.45.164';
$port       = 65002;
$username   = 'u841409365';
$password   = 'Eash@2005';
$remotBase  = 'domains/test-technoprint.online/public_html/erpv2/';

echo "==========================================================\n";
echo "  Communicate Fix — SFTP Deploy\n";
echo "==========================================================\n";

$files = [
    // [local path (relative to this script), remote path (relative to erpv2/)]
    [
        'local'  => __DIR__ . '/erp/app/Http/Controllers/SuperAdmin/Communicate/CommunicateController.php',
        'remote' => $remotBase . 'app/Http/Controllers/SuperAdmin/Communicate/CommunicateController.php',
        'label'  => 'CommunicateController.php',
    ],
    [
        'local'  => __DIR__ . '/erp/resources/views/backEnd/superAdmin/communicate/index.blade.php',
        'remote' => $remotBase . 'resources/views/backEnd/superAdmin/communicate/index.blade.php',
        'label'  => 'communicate/index.blade.php',
    ],
];

try {
    $sftp = new SFTP($host, $port);
    if (!$sftp->login($username, $password)) {
        throw new Exception("LOGIN FAILED — check credentials.");
    }
    echo "✅ Connected to {$host}:{$port}\n\n";

    // ── Upload each file ──────────────────────────────────────────
    foreach ($files as $f) {
        echo "Uploading [{$f['label']}]... ";
        if (!file_exists($f['local'])) {
            echo "❌ LOCAL FILE NOT FOUND: {$f['local']}\n";
            continue;
        }
        if ($sftp->put($f['remote'], $f['local'], SFTP::SOURCE_LOCAL_FILE)) {
            echo "✅ OK\n";
        } else {
            echo "❌ UPLOAD FAILED\n";
        }
    }

    // ── Diagnose the DB live: check sm_schools ────────────────────
    echo "\n----------------------------------------------------------\n";
    echo "Running remote DB diagnostic (schools + emails)...\n";
    echo "----------------------------------------------------------\n";
    $diagScript = <<<'PHP'
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "\n=== sm_schools table ===\n";
echo "Has active_status: " . (Schema::hasColumn('sm_schools','active_status') ? 'YES' : 'NO') . "\n";
echo "Has school_group_id: " . (Schema::hasColumn('sm_schools','school_group_id') ? 'YES' : 'NO') . "\n";
echo "Total rows: " . DB::table('sm_schools')->count() . "\n";
echo "Active (active_status=1): " . DB::table('sm_schools')->where('active_status',1)->count() . "\n";
echo "With non-empty email: " . DB::table('sm_schools')->where('active_status',1)->whereNotNull('email')->where('email','!=','')->count() . "\n";
echo "\nSchool list:\n";
$schools = DB::table('sm_schools')->select('id','school_name','email','active_status')->get();
foreach ($schools as $s) {
    $emailStr = $s->email ? $s->email : '(NO EMAIL)';
    $status   = $s->active_status ? 'active' : 'inactive';
    echo "  [{$s->id}] {$s->school_name} | {$emailStr} | {$status}\n";
}

echo "\n=== school_groups table ===\n";
if (Schema::hasTable('school_groups')) {
    $groups = DB::table('school_groups')->select('id','name','active_status')->get();
    echo "Total groups: " . count($groups) . "\n";
    foreach ($groups as $g) {
        echo "  [{$g->id}] {$g->name} | " . ($g->active_status ? 'active' : 'inactive') . "\n";
    }
} else {
    echo "school_groups table does NOT exist.\n";
}

echo "\n=== MAIL config ===\n";
echo "MAIL_MAILER: " . env('MAIL_MAILER') . "\n";
echo "MAIL_HOST: " . env('MAIL_HOST') . "\n";
echo "MAIL_USERNAME: " . (env('MAIL_USERNAME') ? env('MAIL_USERNAME') : '(EMPTY)') . "\n";
echo "MAIL_FROM_ADDRESS: " . env('MAIL_FROM_ADDRESS') . "\n";
PHP;

    // Upload diagnostic script
    $remDiag = $remotBase . '_comm_diag.php';
    $sftp->put($remDiag, $diagScript);

    $diagOutput = $sftp->exec("cd {$remotBase} && php _comm_diag.php 2>&1");
    echo $diagOutput;
    $sftp->exec("rm {$remotBase}_comm_diag.php");

    // ── Clear all caches ──────────────────────────────────────────
    echo "\n----------------------------------------------------------\n";
    echo "Clearing Laravel caches on production...\n";
    echo "----------------------------------------------------------\n";
    $cacheOut = $sftp->exec(
        "cd {$remotBase} && " .
        "php artisan view:clear 2>&1 && " .
        "php artisan cache:clear 2>&1 && " .
        "php artisan config:clear 2>&1 && " .
        "php artisan route:clear 2>&1"
    );
    echo $cacheOut . "\n";

    echo "==========================================================\n";
    echo "✅ Deploy complete!\n";
    echo "Visit: https://erpv2.test-technoprint.online/superadmin/communicate\n";
    echo "==========================================================\n";

} catch (Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
