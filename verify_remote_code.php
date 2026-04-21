<?php
require __DIR__ . '/erp/vendor/autoload.php';
use phpseclib3\Net\SFTP;
$sftp = new SFTP('193.202.45.164', 65002);
$sftp->login('u841409365', 'Eash@2005');
$path = 'domains/test-technoprint.online/public_html/erpv2/app/Http/Controllers/SuperAdmin/Communicate/CommunicateController.php';
$content = $sftp->get($path);
if (strpos($content, '✓ Email sent successfully') !== false) {
    echo "NEW CODE IS ON SERVER";
} else {
    echo "OLD CODE IS STILL ON SERVER";
}
echo "\nFile length: " . strlen($content);
