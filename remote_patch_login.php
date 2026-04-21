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

    echo "=== PATCHING LoginController.php for Multiple User Logic ===\n";
    $path = $remotBase . 'app/Http/Controllers/Auth/LoginController.php';
    $content = $sftp->get($path);
    
    if (!$content) {
        die("Could not read LoginController.php");
    }

    // Logic to insert: If count($users) > 1 and only one matches password, log in directly.
    // We'll target the Multiple User block start at line 329.
    
    $search = "// Multiple User\n        if (count(\$users) > 0 && count(\$users) > 1) {";
    
    $replacement = <<<'PHP'
        // Multiple User
        if (count($users) > 0 && count($users) > 1) {
            $matched_user = null;
            $match_count = 0;
            foreach ($users as $user) {
                if (Hash::check($request->password, $user->password)) {
                    $matched_user = $user;
                    $match_count++;
                }
            }
            
            // DEEP FIX: If exactly one user matches this password across all tenants, log them in directly
            if ($match_count == 1) {
                $user = $matched_user;
                app()->forgetInstance('school');
                app()->instance('school', $user->school);
                $request->merge(['school_id' => $user->school_id]);
                $gs = SmGeneralSettings::where('school_id', $user->school_id)->first();
                session()->forget('generalSetting');
                session()->put('generalSetting', $gs);
                $this->guard()->login($user);
                if (Auth::check() && Auth::user()->active_status != 0) {
                     userStatusChange(auth()->user()->id, 1);
                     return $this->sendLoginResponse($request);
                }
            }
PHP;

    if (strpos($content, 'DEEP FIX: If exactly one user matches this password') === false) {
        $content = str_replace($search, $replacement, $content);
        if ($sftp->put($path, $content)) {
            echo "✅ LoginController.php patched successfully.\n";
        } else {
            echo "❌ Failed to update LoginController.php.\n";
        }
    } else {
        echo "⚠️ Patch already present.\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
