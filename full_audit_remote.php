<?php
require __DIR__ . '/erp/vendor/autoload.php';
use phpseclib3\Net\SFTP;

$host = '193.202.45.164';
$port = 65002;
$username = 'u841409365';
$password = 'Eash@2005';
$remotBase = 'domains/test-technoprint.online/public_html/erpv2/';

try {
    $sftp = new SFTP($host, $port);
    if (!$sftp->login($username, $password)) die("LOGIN FAILED");

    $diagScript = <<<'PHP'
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = [
    'sm_transfer_certificates',
    'sm_medical_records',
    'sm_vaccination_records',
    'sm_book_banks',
    'sm_book_bank_issues',
    'sm_thirukkurals',
    'sm_vendors',
    'sm_purchase_orders',
    'sm_vendor_payments',
    'sm_hostels',
    'sm_hostel_rooms',
    'sm_hostel_allocations',
    'sm_hostel_fees',
    'sm_hostel_meals',
];

echo "=== TABLE EXISTENCE & ROW COUNTS ===\n";
foreach ($tables as $table) {
    if (Schema::hasTable($table)) {
        $count = DB::table($table)->count();
        echo "✅ $table — $count rows\n";
    } else {
        echo "❌ MISSING: $table\n";
    }
}

echo "\n=== STUDENT FIELD NAMES IN sm_students ===\n";
$cols = Schema::getColumnListing('sm_students');
$relevant = array_filter($cols, fn($c) => str_contains($c, 'name') || str_contains($c, 'first') || str_contains($c, 'last') || $c === 'id');
echo implode(", ", $relevant) . "\n";

echo "\n=== HOSTEL ALLOCATIONS LOGIC CHECK ===\n";
$alloc = DB::table('sm_hostel_allocations')->first();
if ($alloc) {
    echo "Sample alloc: hostel_id={$alloc->hostel_id}, room_id={$alloc->room_id}, student_id={$alloc->student_id}\n";
} else {
    echo "No allocations yet.\n";
}
PHP;

    $sftp->put($remotBase . 'full_audit.php', $diagScript);
    echo $sftp->exec("cd " . $remotBase . " && php full_audit.php");
    $sftp->exec("rm " . $remotBase . "full_audit.php");

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
