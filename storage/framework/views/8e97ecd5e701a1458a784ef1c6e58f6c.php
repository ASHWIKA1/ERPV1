<header class="sa-header">
    <div class="sa-header-left">
        <button class="sa-mobile-toggle" type="button">
            <i class="fas fa-bars"></i>
        </button>
        <h4><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h4>
    </div>

    <div class="sa-header-right">
        <button class="sa-header-btn sa-btn-outline" id="theme-toggle" type="button" title="Toggle Light/Dark Mode" style="border: none; font-size: 16px;">
            <i class="fas fa-sun" id="theme-icon"></i>
        </button>

        <form action="<?php echo e(route('superadmin.logout')); ?>" method="POST" style="display: inline;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="sa-header-btn sa-btn-logout">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </button>
        </form>
    </div>
</header>
<?php /**PATH /Users/eash/Downloads/erpv2Backup/resources/views/backEnd/superAdmin/layouts/header.blade.php ENDPATH**/ ?>