<?php
if (!defined('SITE_URL')) {
    die('Access denied');
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>سیستم فروش کیان ورنا</title>
    
    <!-- Bootstrap CSS RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Vazir Font -->
    <link href="https://fonts.googleapis.com/css2?family=Vazir:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Vazir', sans-serif;
        }
        
        .sidebar {
            background-color: #198754;
            min-height: 100vh;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.9);
            border-radius: 6px;
            margin: 2px 8px;
            padding: 10px 15px;
            transition: all 0.2s ease;
        }
        
        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.15);
            color: white;
        }
        
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            color: white;
            font-weight: 600;
        }
        
        .sidebar-heading {
            color: rgba(255,255,255,0.7) !important;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2rem !important;
            margin-bottom: 0.5rem !important;
        }
        
        .sidebar-sticky-bottom {
            background-color: rgba(255,255,255,0.1);
            border-radius: 8px;
            margin: 15px;
        }
        
        .navbar {
            background-color: #198754;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .dropdown-menu {
            border: 1px solid #dee2e6;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .card {
            border: 1px solid #dee2e6;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 8px;
        }
        
        .card-header {
            background-color: #f8f9fa;
            border-radius: 8px 8px 0 0 !important;
            border-bottom: 1px solid #dee2e6;
        }
        
        .btn-primary {
            background-color: #198754;
            border-color: #198754;
            border-radius: 6px;
        }
        
        .btn-primary:hover {
            background-color: #157347;
            border-color: #146c43;
        }
        
        .btn-success {
            background-color: #198754;
            border-color: #198754;
        }
        
        .btn-success:hover {
            background-color: #157347;
            border-color: #146c43;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(25, 135, 84, 0.05);
        }
        
        .badge {
            border-radius: 4px;
            font-weight: 500;
        }
        
        .bg-success {
            background-color: #198754 !important;
        }
        
        .text-success {
            color: #198754 !important;
        }
        
        @media print {
            .sidebar, .navbar, .btn-toolbar, .no-print {
                display: none !important;
            }
            
            main {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }
        }
    </style>
</head>
<body>
    <!-- Header Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo SITE_URL; ?>admin/">
                <i class="fas fa-store me-2"></i>
                <span class="fw-bold">سیستم فروش کیان ورنا</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>admin/">
                            <i class="fas fa-tachometer-alt me-1"></i>داشبورد
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="ordersDropdown" role="button" 
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-shopping-cart me-1"></i>سفارش‌ها
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="ordersDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/orders/">همه سفارش‌ها</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/orders/?status=pending">در انتظار تایید</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/orders/?status=approved">تایید شده</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" 
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-chart-bar me-1"></i>گزارشات
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/reports/orders.php">گزارش سفارش‌ها</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/reports/customers.php">گزارش مشتریان</a></li>
                            <?php if (get_user_role() == 'system_admin'): ?>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/reports/wallets.php">گزارش کیف پول‌ها</a></li>
                            <?php endif; ?>
                        </ul>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" 
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-2"></i>
                            <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <span class="dropdown-item-text">
                                    <small class="text-muted">نقش: <?php echo translate_user_role(get_user_role()); ?></small>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/users/edit.php?id=<?php echo $_SESSION['user_id']; ?>">
                                <i class="fas fa-edit me-2"></i>ویرایش پروفایل
                            </a></li>
                            <?php if (get_user_role() == 'system_admin'): ?>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/settings/">
                                    <i class="fas fa-cog me-2"></i>تنظیمات سیستم
                                </a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo SITE_URL; ?>logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>خروج
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>