<?php
/**
 * finalize_production_steps.php
 * Script to flush OpCache and update .env on production.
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

    // ── 1. Update .env to use 'log' driver ────────────────────────
    echo "Updating remote .env to use log driver... ";
    $envPath = $remotBase . '.env';
    $envContent = $sftp->get($envPath);
    if ($envContent) {
        $newEnv = preg_replace('/MAIL_MAILER=smtp/', 'MAIL_MAILER=log', $envContent);
        if ($sftp->put($envPath, $newEnv)) {
            echo "✅ Done\n";
        } else {
            echo "❌ Failed to write .env\n";
        }
    } else {
        echo "❌ Could not read .env\n";
    }

    // ── 2. Force OpCache Flush ────────────────────────────────────
    echo "Creating OpCache flush script... ";
    $flushScript = "<?php if(function_exists('opcache_reset')) { opcache_reset(); echo 'OPCACHE_RESET_SUCCESS'; } else { echo 'OPCACHE_NOT_FOUND'; } ?>";
    $flushPath = $remotBase . 'flush_op.php';
    if ($sftp->put($flushPath, $flushScript)) {
        echo "✅ OK\n";
        
        echo "Calling OpCache flush remotely... ";
        // We use curl or file_get_contents to hit the web endpoint since ARTISAN doesn't always clear the FPM/Apache OpCache
        $url = "https://erpv2.test-technoprint.online/flush_op.php";
        $response = file_get_contents($url);
        echo "Response: " . ($response ?: 'NO_RESPONSE') . "\n";
        
        $sftp->exec("rm " . $flushPath);
        echo "Removed flush script from server.\n";
    }

    // ── 3. Clear artisan caches again ─────────────────────────────
    echo "Clearing Artisan caches... ";
    $sftp->exec("cd {$remotBase} && php artisan config:clear && php artisan cache:clear && php artisan view:clear");
    echo "✅ Done\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
