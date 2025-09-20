<nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <!-- داشبورد -->
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" 
                   href="<?php echo SITE_URL; ?>admin/">
                    <i class="fas fa-tachometer-alt me-2"></i>داشبورد
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>مدیریت کاربران</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/users/">
                    <i class="fas fa-users me-2"></i>لیست کاربران
                </a>
            </li>
            <?php if (get_user_role() == 'system_admin'): ?>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/users/add.php">
                    <i class="fas fa-user-plus me-2"></i>افزودن کاربر
                </a>
            </li>
            <?php endif; ?>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>محصولات و دسته‌بندی</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/products/">
                    <i class="fas fa-box me-2"></i>لیست محصولات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/products/add.php">
                    <i class="fas fa-plus me-2"></i>افزودن محصول
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/categories/">
                    <i class="fas fa-tags me-2"></i>دسته‌بندی‌ها
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/categories/add.php">
                    <i class="fas fa-tag me-2"></i>افزودن دسته‌بندی
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>مدیریت سفارش‌ها</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/orders/">
                    <i class="fas fa-shopping-cart me-2"></i>لیست سفارش‌ها
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/orders/?status=pending">
                    <i class="fas fa-clock me-2"></i>در انتظار تایید
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/orders/?status=approved">
                    <i class="fas fa-check me-2"></i>تایید شده
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>قوانین و تنظیمات</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/order_rules/">
                    <i class="fas fa-gift me-2"></i>قوانین سفارش
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/wallet_rules/">
                    <i class="fas fa-star me-2"></i>قوانین کیف پول
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>گزارش‌گیری</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/reports/orders.php">
                    <i class="fas fa-chart-bar me-2"></i>گزارش سفارش‌ها
                </a>
            </li>
            <?php if (get_user_role() == 'system_admin'): ?>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/reports/wallets.php">
                    <i class="fas fa-wallet me-2"></i>گزارش کیف پول‌ها
                </a>
            </li>
            <?php endif; ?>
        </ul>

        <?php if (get_user_role() == 'system_admin'): ?>
        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>تنظیمات سیستم</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/settings/">
                    <i class="fas fa-cog me-2"></i>تنظیمات عمومی
                </a>
            </li>
        </ul>
        <?php endif; ?>

        <!-- اطلاعات کاربر -->
        <div class="sidebar-sticky-bottom mt-4 p-3 bg-light rounded">
            <div class="text-center">
                <small class="text-muted d-block">نقش شما:</small>
                <strong class="text-primary">
                    <?php echo translate_user_role(get_user_role()); ?>
                </strong>
            </div>
            <hr class="my-2">
            <div class="text-center">
                <small class="text-muted">
                    <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                </small>
            </div>
        </div>
    </div>
</nav>