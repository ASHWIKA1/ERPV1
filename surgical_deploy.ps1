# Surgical Deployment Script for ERP Fixes
$host_ip = "193.202.45.164"
$port = 65002
$user = "u841409365"
$password = "Eash@2005"
$remote_base = "domains/test-technoprint.online/public_html/erpv2/"

$files = @(
    "erp/app/Helpers/Helper.php",
    "erp/app/Http/Controllers/Admin/StudentInfo/SmStudentSettingController.php",
    "erp/Modules/Lesson/Http/Controllers/LessonPlanController.php",
    "erp/modules_statuses.json",
    "erp/app/Http/Controllers/Admin/SchoolExtensionController.php",
    "erp/resources/views/backEnd/medical/index.blade.php",
    "erp/resources/views/backEnd/medical/vaccination_index.blade.php",
    "erp/resources/views/backEnd/tc/index.blade.php",
    "erp/production_seeder.php",
    "erp/fix_sidebar.php"
)

# Ensure pscp is available or use scp
foreach ($file in $files) {
    echo "Pushing $file ..."
    $local_path = $file
    $remote_path = $remote_base + $file
    
    # Standard SCP command (assuming SSH key or handled by environment)
    # Since we have a password, we might need to use 'sshpass' or similar if available, 
    # but on Windows, the user's pscp or scp might be preferred.
    scp -P $port $local_path "$user@$host_ip`:$remote_path"
}
