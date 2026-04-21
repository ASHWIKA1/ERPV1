<?php
/**
 * emergency_fix_deploy.php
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

    echo "Uploading corrected index.blade.php... ";
    $localBlade = __DIR__ . '/erp/resources/views/backEnd/superAdmin/communicate/index.blade.php';
    $remoteBlade = $remotBase . 'resources/views/backEnd/superAdmin/communicate/index.blade.php';
    if ($sftp->put($remoteBlade, $localBlade, SFTP::SOURCE_LOCAL_FILE)) {
        echo "✅ SUCCESS\n";
    } else {
        echo "❌ FAILED\n";
    }

    echo "Uploading hardened SchoolScope.php... ";
    $localScope = __DIR__ . '/erp/app/Scopes/SchoolScope.php';
    $remoteScope = $remotBase . 'app/Scopes/SchoolScope.php';
    if ($sftp->put($remoteScope, $localScope, SFTP::SOURCE_LOCAL_FILE)) {
        echo "✅ SUCCESS\n";
    } else {
        echo "❌ FAILED\n";
    }

    echo "Uploading secured .env configuration... ";
    $localEnv = __DIR__ . '/erp/.env';
    $remoteEnv = $remotBase . '.env';
    if ($sftp->put($remoteEnv, $localEnv, SFTP::SOURCE_LOCAL_FILE)) {
        echo "✅ SUCCESS\n";
    } else {
        echo "❌ FAILED\n";
    }

    $patchedControllers = [
        'app/Http/Controllers/SuperAdmin/SchoolManagement/SchoolController.php',
        'app/Http/Controllers/SuperAdmin/Users/UsersController.php',
        'app/Http/Controllers/SuperAdmin/Users/SchoolAdminController.php',
        'app/Http/Controllers/SuperAdmin/Users/TenantUsersController.php',
    ];

    foreach ($patchedControllers as $path) {
        $name = basename($path);
        echo "Uploading hardened {$name}... ";
        $localFile = __DIR__ . '/erp/' . $path;
        $remoteFile = $remotBase . $path;
        if ($sftp->put($remoteFile, $localFile, SFTP::SOURCE_LOCAL_FILE)) {
            echo "✅ SUCCESS\n";
        } else {
            echo "❌ FAILED\n";
        }
    }

    echo "Clearing all Artisan caches... ";
    echo $sftp->exec("cd {$remotBase} && php artisan view:clear && php artisan cache:clear && php artisan config:clear && php artisan route:clear 2>&1") . "\n";
    echo "✅ Done\n";

    echo "Flushing OpCache... ";
    $flushScript = "<?php opcache_reset(); echo 'RESET_OK'; ?>";
    $sftp->put($remotBase . 'emergency_flush.php', $flushScript);
    file_get_contents("https://erpv2.test-technoprint.online/emergency_flush.php");
    $sftp->exec("rm " . $remotBase . "emergency_flush.php");
    echo "✅ Done\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
