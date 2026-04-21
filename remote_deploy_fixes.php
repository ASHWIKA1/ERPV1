<?php
require __DIR__ . '/erp/vendor/autoload.php';
use phpseclib3\Net\SFTP;

$host = '193.202.45.164';
$port = 65002;
$username = 'u841409365';
$password = 'Eash@2005';
$remotBase = 'domains/test-technoprint.online/public_html/erpv2/';

$filesToUpload = [
    'erp/resources/views/backEnd/hostel/allocation.blade.php' => 'resources/views/backEnd/hostel/allocation.blade.php',
    'erp/app/Http/Controllers/Admin/SchoolExtensionController.php' => 'app/Http/Controllers/Admin/SchoolExtensionController.php',
    'erp/resources/views/backEnd/bookBank/issue.blade.php' => 'resources/views/backEnd/bookBank/issue.blade.php',
    'erp/resources/views/backEnd/bookBank/index.blade.php' => 'resources/views/backEnd/bookBank/index.blade.php',
    'erp/resources/views/backEnd/hostel/meals.blade.php' => 'resources/views/backEnd/hostel/meals.blade.php',
    'erp/resources/views/backEnd/hostel/index.blade.php' => 'resources/views/backEnd/hostel/index.blade.php',
    'erp/routes/admin_school_extensions.php' => 'routes/admin_school_extensions.php'
];

try {
    $sftp = new SFTP($host, $port);
    if (!$sftp->login($username, $password)) die("LOGIN FAILED");

    echo "Uploading modified files to production...\n";
    foreach ($filesToUpload as $local => $remote) {
        $localPath = __DIR__ . '/' . $local;
        $remotePath = $remotBase . $remote;
        
        if (!file_exists($localPath)) {
            echo "❌ Local file not found: $local\n";
            continue;
        }

        if ($sftp->put($remotePath, file_get_contents($localPath))) {
            echo "✅ Uploaded: $remote\n";
        } else {
            echo "❌ Failed to upload: $remote\n";
        }
        usleep(200000); // 0.2s delay to prevent channel flooding
    }
    
    echo "Files pushed successfully.\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
