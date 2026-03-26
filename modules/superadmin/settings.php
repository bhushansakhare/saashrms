<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role('super_admin');
$page_title = 'Platform Settings';

$platform_cid = 0; // Use company_id=0 for platform settings

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/superadmin/settings.php'); }
    $settings = ['platform_name', 'platform_email', 'maintenance_mode', 'max_companies', 'default_subscription_plan'];
    foreach ($settings as $key) {
        $value = sanitize_input($_POST[$key] ?? '');
        set_company_setting($conn, $platform_cid, $key, $value);
    }
    audit_log($conn, 'update', 'settings', 'Updated platform settings');
    flash('success', 'Settings updated successfully.');
    redirect(APP_URL . '/modules/superadmin/settings.php');
}

$settings = [];
$keys = ['platform_name' => APP_NAME, 'platform_email' => 'admin@hrms.com', 'maintenance_mode' => '0', 'max_companies' => '100', 'default_subscription_plan' => 'free'];
foreach ($keys as $key => $default) { $settings[$key] = get_company_setting($conn, $platform_cid, $key, $default); }

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Platform Settings</h3></div>
    <div class="card-body">
        <form method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group"><label class="form-label">Platform Name</label><input type="text" name="platform_name" class="form-control" value="<?php echo sanitize_output($settings['platform_name']); ?>"></div>
            <div class="form-group"><label class="form-label">Platform Email</label><input type="email" name="platform_email" class="form-control" value="<?php echo sanitize_output($settings['platform_email']); ?>"></div>
            <div class="form-group"><label class="form-label">Maintenance Mode</label><select name="maintenance_mode" class="form-control"><option value="0" <?php echo $settings['maintenance_mode']==='0'?'selected':''; ?>>Off</option><option value="1" <?php echo $settings['maintenance_mode']==='1'?'selected':''; ?>>On</option></select></div>
            <div class="form-group"><label class="form-label">Max Companies</label><input type="number" name="max_companies" class="form-control" value="<?php echo sanitize_output($settings['max_companies']); ?>"></div>
            <div class="form-group"><label class="form-label">Default Subscription Plan</label><select name="default_subscription_plan" class="form-control"><?php foreach(['free','basic','professional','enterprise'] as $p): ?><option value="<?php echo $p; ?>" <?php echo $settings['default_subscription_plan']===$p?'selected':''; ?>><?php echo ucfirst($p); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
