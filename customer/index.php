<?php
require_once '../config/config.php';

if (!is_logged_in()) {
    redirect(SITE_URL . 'login.php');
}

if (get_user_role() != 'customer') {
    redirect(SITE_URL . 'admin/');
}

$product = new Product($db);
$category = new Category($db);
$wallet = new Wallet($db);
$walletRule = new WalletRule($db);
$order = new Order($db);

$total_products = $product->count();
$categories_list = $category->getMainCategories();
$recent_products = $product->getAll(6, 0);

// اطلاعات کیف پول
$wallet_balance = $wallet->getBalance($_SESSION['user_id']);
$applicable_rules = $walletRule->getApplicableRulesForUser($_SESSION['user_id']);

// آمار سفارش‌ها
$user_orders = $order->getUserOrders($_SESSION['user_id'], 5);
$total_orders = count($user_orders);
$pending_orders = $order->getUserOrdersByStatus($_SESSION['user_id'], 'pending');
$approved_orders = $order->getUserOrdersByStatus($_SESSION['user_id'], 'approved');

$customer_type = get_customer_type();
$customer_type_fa = translate_customer_type($customer_type);

$page_title = 'پنل مشتری';
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-12 px-md-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">پنل مشتری</h1>
                <div class="btn-toolbar">
                    <small class="text-muted">
                        خوش آمدید، <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                        <br>
                        <span class="badge bg-info"><?php echo $customer_type_fa; ?></span>
                    </small>
                </div>
            </div>

            <!-- آمار سریع -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card bg-primary text-white h-100 dashboard-card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col mr-2">
                                    <div class="font-weight-bold text-uppercase mb-1">کل محصولات</div>
                                    <div class="h5 mb-0"><?php echo number_format($total_products); ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-box fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card bg-success text-white h-100 dashboard-card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col mr-2">
                                    <div class="font-weight-bold text-uppercase mb-1">سفارش‌های من</div>
                                    <div class="h5 mb-0"><?php echo number_format($total_orders); ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-shopping-cart fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card bg-warning text-white h-100 dashboard-card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col mr-2">
                                    <div class="font-weight-bold text-uppercase mb-1">کیف پول</div>
                                    <div class="h5 mb-0"><?php echo number_format($wallet_balance); ?></div>
                                    <small>ریال</small>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-wallet fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card bg-info text-white h-100 dashboard-card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col mr-2">
                                    <div class="font-weight-bold text-uppercase mb-1">دسته‌بندی‌ها</div>
                                    <div class="h5 mb-0"><?php echo number_format(count($categories_list)); ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-tags fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- دسترسی‌های اصلی -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-bolt me-2"></i>دسترسی‌های سریع
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- ثبت سفارش جدید -->
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <a href="order.php" class="btn btn-primary btn-lg w-100 h-100 d-flex flex-column align-items-center justify-content-center quick-access-btn">
                                        <i class="fas fa-plus-circle fa-3x mb-3"></i>
                                        <h6 class="mb-2">ثبت سفارش جدید</h6>
                                        <small>شروع خرید و انتخاب محصولات</small>
                                    </a>
                                </div>

                                <!-- مشاهده محصولات -->
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <a href="products.php" class="btn btn-success btn-lg w-100 h-100 d-flex flex-column align-items-center justify-content-center quick-access-btn">
                                        <i class="fas fa-shopping-bag fa-3x mb-3"></i>
                                        <h6 class="mb-2">مشاهده محصولات</h6>
                                        <small><?php echo number_format($total_products); ?> محصول موجود</small>
                                    </a>
                                </div>

                                <!-- سفارش‌های من -->
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <a href="my_orders.php" class="btn btn-info btn-lg w-100 h-100 d-flex flex-column align-items-center justify-content-center quick-access-btn position-relative">
                                        <i class="fas fa-list-alt fa-3x mb-3"></i>
                                        <h6 class="mb-2">سفارش‌های من</h6>
                                        <small><?php echo number_format($total_orders); ?> سفارش ثبت شده</small>
                                        <?php if (count($pending_orders) > 0): ?>
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning">
                                                <?php echo count($pending_orders); ?>
                                                <span class="visually-hidden">سفارشات در انتظار</span>
                                            </span>
                                        <?php endif; ?>
                                    </a>
                                </div>

                                <!-- کیف پول -->
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <a href="wallet.php" class="btn btn-warning btn-lg w-100 h-100 d-flex flex-column align-items-center justify-content-center quick-access-btn">
                                        <i class="fas fa-wallet fa-3x mb-3"></i>
                                        <h6 class="mb-2">کیف پول شگفت‌انگیز</h6>
                                        <small><?php echo format_price($wallet_balance); ?></small>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- دسترسی‌های تکمیلی -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-user-cog me-2"></i>مدیریت حساب
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <a href="profile.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-user-edit me-2 text-primary"></i>
                                        <strong>ویرایش پروفایل</strong>
                                        <br><small class="text-muted">تغییر اطلاعات شخصی و رمز عبور</small>
                                    </div>
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                                
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-id-badge me-2 text-info"></i>
                                        <strong>نوع مشتری</strong>
                                        <br><small class="text-muted">وضعیت فعلی شما</small>
                                    </div>
                                    <span class="badge bg-info"><?php echo $customer_type_fa; ?></span>
                                </div>
                                
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-calendar me-2 text-success"></i>
                                        <strong>عضویت از</strong>
                                        <br><small class="text-muted">تاریخ ثبت‌نام</small>
                                    </div>
                                    <small class="text-muted">
                                        <?php 
                                        $user = new User($db);
                                        $user_info = $user->getById($_SESSION['user_id']);
                                        echo date('Y/m/d', strtotime($user_info['created_at'])); 
                                        ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-line me-2"></i>وضعیت خرید
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="border-end">
                                        <h4 class="text-warning"><?php echo count($pending_orders); ?></h4>
                                        <small class="text-muted">در انتظار</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border-end">
                                        <h4 class="text-success"><?php echo count($approved_orders); ?></h4>
                                        <small class="text-muted">تایید شده</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-primary"><?php echo $total_orders; ?></h4>
                                    <small class="text-muted">کل سفارش</small>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="d-grid gap-2">
                                <a href="my_orders.php" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>مشاهده همه سفارشات
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- کیف پول شگفت‌انگیز -->
            <?php if (!empty($applicable_rules) || $wallet_balance > 0): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-warning">
                        <div class="card-header bg-warning text-dark">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-star me-2"></i>کیف پول شگفت‌انگیز
                                </h5>
                                <a href="wallet.php" class="btn btn-outline-dark btn-sm">
                                    مشاهده کامل
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h3 class="text-warning"><?php echo format_price($wallet_balance); ?></h3>
                                        <small class="text-muted">موجودی فعلی</small>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <?php if (!empty($applicable_rules)): ?>
                                        <h6>فرصت‌های پاداش:</h6>
                                        <?php
                                        $top_rules = array_slice($applicable_rules, 0, 2);
                                        foreach ($top_rules as $rule):
                                            $is_qualified = $rule['user_progress']['is_qualified'];
                                            $already_applied = $rule['user_progress']['already_applied'];
                                        ?>
                                            <div class="mb-2 p-2 rounded <?php echo $is_qualified ? 'bg-light-success' : 'bg-light'; ?>">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($rule['name']); ?></strong>
                                                        <br><small class="text-success">پاداش: <?php echo format_price($rule['reward_amount']); ?></small>
                                                    </div>
                                                    <div class="text-center">
                                                        <?php if ($already_applied): ?>
                                                            <span class="badge bg-success">اعمال شده</span>
                                                        <?php elseif ($is_qualified): ?>
                                                            <span class="badge bg-warning">واجد شرایط</span>
                                                        <?php else: ?>
                                                            <small class="text-muted">
                                                                <?php if ($rule['user_progress']['orders_needed'] > 0): ?>
                                                                    <?php echo $rule['user_progress']['orders_needed']; ?> سفارش دیگر
                                                                <?php endif; ?>
                                                                <?php if ($rule['user_progress']['amount_needed'] > 0): ?>
                                                                    <br><?php echo format_price($rule['user_progress']['amount_needed']); ?> خرید بیشتر
                                                                <?php endif; ?>
                                                            </small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        
                                        <div class="text-center mt-3">
                                            <a href="order.php" class="btn btn-primary btn-sm me-2">
                                                <i class="fas fa-shopping-cart me-1"></i>شروع خرید
                                            </a>
                                            <a href="wallet.php" class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-eye me-1"></i>مشاهده همه قوانین
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-muted mb-2">با ثبت سفارش‌های بیشتر، از پاداش‌های ویژه بهره‌مند شوید!</p>
                                        <a href="order.php" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus me-1"></i>ثبت سفارش
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- دسته‌بندی‌های محصولات -->
            <?php if (!empty($categories_list)): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-tags me-2"></i>دسته‌بندی‌های محصولات
                            </h5>
                            <a href="products.php" class="btn btn-outline-primary btn-sm">
                                مشاهده همه محصولات
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php foreach ($categories_list as $cat): ?>
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                        <a href="products.php?category=<?php echo $cat['id']; ?>" 
                                           class="btn btn-outline-secondary w-100 p-3 category-btn d-flex flex-column align-items-center">
                                            <i class="fas fa-tag fa-2x mb-2 text-primary"></i>
                                            <strong class="mb-1"><?php echo htmlspecialchars($cat['name']); ?></strong>
                                            <?php if ($cat['product_count'] > 0): ?>
                                                <small class="text-muted"><?php echo $cat['product_count']; ?> محصول</small>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- سفارش‌های اخیر -->
            <?php if (!empty($user_orders)): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-clock me-2"></i>آخرین سفارش‌ها
                            </h5>
                            <a href="my_orders.php" class="btn btn-sm btn-outline-primary">
                                مشاهده همه
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>شماره</th>
                                            <th>تاریخ</th>
                                            <th>تعداد آیتم</th>
                                            <th>مبلغ نهایی</th>
                                            <th>وضعیت</th>
                                            <th>عملیات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($user_orders as $order_item): ?>
                                            <tr>
                                                <td><strong>#<?php echo $order_item['order_number']; ?></strong></td>
                                                <td><small><?php echo date('Y/m/d', strtotime($order_item['created_at'])); ?></small></td>
                                                <td><?php echo $order_item['items_count']; ?> محصول</td>
                                                <td><strong><?php echo format_price($order_item['final_amount']); ?></strong></td>
                                                <td>
                                                    <?php
                                                    $status_class = match($order_item['status']) {
                                                        'pending' => 'bg-warning',
                                                        'approved' => 'bg-success',
                                                        'cancelled' => 'bg-danger',
                                                        'preparing' => 'bg-info',
                                                        'ready' => 'bg-primary',
                                                        'shipped' => 'bg-secondary',
                                                        'delivered' => 'bg-dark',
                                                        default => 'bg-secondary'
                                                    };
                                                    ?>
                                                    <span class="badge <?php echo $status_class; ?>">
                                                        <?php echo Order::translateStatus($order_item['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-outline-primary btn-sm" 
                                                            onclick="viewOrderDetails(<?php echo $order_item['id']; ?>)">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- جدیدترین محصولات -->
            <?php if (!empty($recent_products)): ?>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h5 class="mb-0">
                                <i class="fas fa-sparkles me-2"></i>جدیدترین محصولات
                            </h5>
                            <a href="products.php" class="btn btn-sm btn-outline-primary">
                                مشاهده همه
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php foreach ($recent_products as $product_item): ?>
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        <div class="card h-100 product-preview-card">
                                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                                 style="height: 200px;">
                                                <?php if ($product_item['main_image_url']): ?>
                                                    <img src="<?php echo htmlspecialchars($product_item['main_image_url']); ?>" 
                                                         class="img-fluid" style="max-height: 100%; object-fit: cover;">
                                                <?php else: ?>
                                                    <i class="fas fa-image fa-3x text-muted"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div class="card-body">
                                                <h6 class="card-title"><?php echo htmlspecialchars($product_item['name']); ?></h6>
                                                <p class="card-text">
                                                    <small class="text-muted">
                                                        کد: <?php echo htmlspecialchars($product_item['code']); ?>
                                                    </small>
                                                </p>
                                                
                                                <div class="price-display">
                                                    <?php
                                                    $price = $product->getPrice($product_item['id'], $customer_type);
                                                    echo format_price($price);
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-transparent">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <small class="text-muted">
                                                        <?php echo date('Y/m/d', strtotime($product_item['created_at'])); ?>
                                                    </small>
                                                    
                                                    <a href="products.php" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </main>
    </div>
</div>

<style>
.bg-light-success {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.quick-access-btn {
    transition: all 0.3s ease;
    min-height: 140px;
    text-decoration: none;
    color: white;
}

.quick-access-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    color: white;
}

.category-btn {
    transition: all 0.3s ease;
    min-height: 100px;
    text-decoration: none;
}

.category-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    border-color: #007bff;
}

.product-preview-card {
    transition: transform 0.3s ease;
}

.product-preview-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.dashboard-card {
    transition: transform 0.3s ease;
}

.dashboard-card:hover {
    transform: translateY(-3px);
}

.price-display {
    font-size: 1.1rem;
    font-weight: 600;
    color: #28a745;
}

.list-group-item-action {
    transition: all 0.2s ease;
}

.list-group-item-action:hover {
    background-color: #f8f9fa;
    transform: translateX(-3px);
}
</style>

<script>
// نمایش جزئیات سفارش (مشابه my_orders.php)
function viewOrderDetails(orderId) {
    // کد مشابه my_orders.php
    window.location.href = `my_orders.php#order-${orderId}`;
}
</script>

<?php include '../includes/footer.php'; ?>