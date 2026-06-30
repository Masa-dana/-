<?php
include 'db.php';
session_start();

// 1. تحديد اللغة والاتجاهات
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'SA';

$languages = [
    'SA' => [
        'dir' => 'rtl',
        'title' => 'قائمة المفضلة | شركة السيوري',
        'search_placeholder' => 'البحث عن المنتجات...',
        'nav_home' => 'الرئيسية',
        'nav_shop' => 'المتجر',
        'nav_categories' => 'الفئات',
        'nav_offers' => 'العروض',
        'breadcrumb_home' => 'الرئيسية',
        'breadcrumb_current' => 'قائمة المفضلة',
        'page_title' => 'قائمة المفضلة',
        'page_subtitle' => 'المنتجات التي تحبها',
        'empty_title' => 'قائمة المفضلة فارغة',
        'empty_desc' => 'ابدأ بإضافة المنتجات التي تحبها إلى قائمة المفضلة وستظهر هنا.',
        'btn_shop' => 'ابدأ التسوق',
        'login' => 'تسجيل الدخول',
        'welcome' => 'مرحباً، ',
    ],
    'US' => [
        'dir' => 'ltr',
        'title' => 'Wishlist | Al-Siyouri Sons Co.',
        'search_placeholder' => 'Search products...',
        'nav_home' => 'Home',
        'nav_shop' => 'Shop',
        'nav_categories' => 'Categories',
        'nav_offers' => 'Offers',
        'breadcrumb_home' => 'Home',
        'breadcrumb_current' => 'Wishlist',
        'page_title' => 'Wishlist',
        'page_subtitle' => 'Products you love',
        'empty_title' => 'Your wishlist is empty',
        'empty_desc' => 'Start adding products you love to your wishlist and they will appear here.',
        'btn_shop' => 'Start Shopping',
        'login' => 'Login',
        'welcome' => 'Welcome, ',
    ],
    'IL' => [
        'dir' => 'rtl',
        'title' => 'רשימת המשאלות | אל-סיורי',
        'search_placeholder' => 'חפש מוצרים...',
        'nav_home' => 'דף הבית',
        'nav_shop' => 'חנות',
        'nav_categories' => 'קטגוריות',
        'nav_offers' => 'מבצעים',
        'breadcrumb_home' => 'דף הבית',
        'breadcrumb_current' => 'רשימת המשאלות',
        'page_title' => 'רשימת המשאלות',
        'page_subtitle' => 'מוצרים שאתה אוהב',
        'empty_title' => 'רשימת המשאלות ריקה',
        'empty_desc' => 'התחל להוסיף מוצרים שאתה אוהב לרשימת המשאלות והם יופיעו כאן.',
        'btn_shop' => 'התחל לקנות',
        'login' => 'התחברות',
        'welcome' => 'שלום, ',
    ]
];

$lang = $languages[$current_lang];

$wishlist_items = isset($_SESSION['wishlist']) ? $_SESSION['wishlist'] : [];
?>

<!DOCTYPE html>
<html lang="<?php echo strtolower($current_lang); ?>" dir="<?php echo $lang['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['title']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #faf7f2;
            --bg-header: rgba(250, 247, 242, 0.85);
            --bg-container: #ffffff;
            --text-main: #3d3115;
            --text-muted: #6e6249;
            --border-color: #ebdcc5;
            --gold-color: #b68a23;
            --bg-shape: #c09632;
        }

        [data-theme="dark"] {
            --bg-primary: #1a150b;
            --bg-header: rgba(26, 21, 11, 0.85);
            --bg-container: #262012;
            --text-main: #f5eedf;
            --text-muted: #c4b9a3;
            --border-color: #4a3e25;
            --gold-color: #b68a23;
            --bg-shape: #4a3e25;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            transition: all 0.3s ease;
            padding-top: 110px; /* يعوض ارتفاع الهيدر الثابت */
        }

        /* --- تنسيق الشريط العلوي الممتد (Header) --- */
        header {
            background-color: var(--bg-header);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 12px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .right-header { display: flex; align-items: center; gap: 40px; }
        .logo-area { display: flex; align-items: center; text-decoration: none; }
        .logo-png-header { width: 60px; height: 60px; object-fit: contain; }
        .nav-links { display: flex; gap: 25px; }
        .nav-links a { color: var(--text-muted); text-decoration: none; font-weight: 600; font-size: 15px; transition: color 0.3s; }
        .nav-links a:hover { color: var(--gold-color); }

        .search-container { flex: 0 1 420px; position: relative; margin: 0 30px; }
        .search-container input {
            width: 100%; padding: 12px 40px 12px 15px;
            background-color: var(--bg-container); border: 1px solid var(--border-color);
            border-radius: 8px; box-sizing: border-box; font-size: 14px;
            color: var(--text-main); outline: none; transition: all 0.3s ease;
        }
        html[dir="rtl"] .search-container i { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
        html[dir="ltr"] .search-container i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
        html[dir="ltr"] .search-container input { padding: 12px 15px 12px 40px; }

        .left-header { display: flex; align-items: center; gap: 30px; }
        .header-icons { display: flex; gap: 20px; color: var(--text-muted); font-size: 18px; align-items: center; }
        .header-icons i:hover { color: var(--gold-color); }

        #theme-toggle { background: transparent; border: none; color: var(--text-muted); font-size: 18px; cursor: pointer; display: flex; align-items: center; outline: none; }
        #theme-toggle:hover { color: var(--gold-color); }

        .lang-dropdown { position: relative; display: inline-block; }
        .lang-trigger { display: flex; align-items: center; gap: 6px; font-size: 14px; font-weight: bold; color: var(--text-muted); cursor: pointer; user-select: none; }
        .lang-trigger:hover { color: var(--gold-color); }
        .lang-menu { position: absolute; top: calc(100% + 15px); width: 240px; background-color: var(--bg-container); border: 1px solid var(--border-color); border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); padding: 15px 10px; z-index: 1000; display: none; }
        html[dir="rtl"] .lang-menu { right: 0; direction: rtl; text-align: right; }
        html[dir="ltr"] .lang-menu { left: 0; direction: ltr; text-align: left; }
        .lang-menu.show { display: block; }
        .lang-title { font-size: 13px; font-weight: bold; color: var(--text-muted); padding: 0 10px 12px 10px; border-bottom: 1px solid var(--border-color); margin-bottom: 8px; }
        .lang-option { display: flex; align-items: center; padding: 10px; border-radius: 8px; cursor: pointer; gap: 12px; }
        .lang-option:hover, .lang-option.active { background-color: var(--bg-primary); }
        .lang-check { width: 16px; color: var(--gold-color); visibility: hidden; font-size: 12px; }
        .lang-option.active .lang-check { visibility: visible; }
        .lang-info { flex: 1; display: flex; flex-direction: column; gap: 2px; }
        .lang-name { font-size: 14px; font-weight: 600; color: var(--text-main); }
        .lang-option.active .lang-name { color: var(--gold-color); }
        .lang-sub { font-size: 11px; color: var(--text-muted); }
        .lang-code { font-size: 14px; font-weight: bold; color: var(--text-main); }

        .btn-login { background-color: var(--gold-color); color: white; border: none; padding: 0 24px; height: 42px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; font-weight: bold; font-size: 14px; cursor: pointer; text-decoration: none; }
        .btn-login:hover { background-color: #946f19; }

        .cart-icon-wrapper { position: relative; cursor: pointer; display: flex; align-items: center; }
        .cart-badge { position: absolute; top: -8px; right: -10px; background-color: var(--gold-color); color: white; font-size: 11px; font-weight: bold; padding: 2px 6px; border-radius: 50%; }
        html[dir="ltr"] .cart-badge { left: -10px; right: auto; }

        /* --- تنسيق محتوى صفحة المفضلة الداخلي --- */
        .wishlist-container {
            max-width: 1100px;
            margin: 0 auto 60px auto;
            padding: 0 20px;
        }

        .breadcrumbs {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 20px;
        }
        html[dir="rtl"] .breadcrumbs { justify-content: flex-start; flex-direction: row; }
        html[dir="ltr"] .breadcrumbs { justify-content: flex-start; }
        .breadcrumbs a { color: var(--text-muted); text-decoration: none; transition: color 0.2s; }
        .breadcrumbs a:hover { color: var(--gold-color); }
        .breadcrumbs i { font-size: 11px; }

        .wishlist-title-area { text-align: center; margin-bottom: 40px; }
        .wishlist-title-area h1 { font-size: 36px; margin: 0 0 8px 0; font-weight: bold; }
        .wishlist-title-area p { font-size: 15px; color: var(--text-muted); margin: 0; }

        .wishlist-card-box {
            background-color: var(--bg-container);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 60px 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 350px;
        }

        .big-heart-icon { font-size: 75px; color: var(--text-muted); margin-bottom: 25px; opacity: 0.7; }
        .wishlist-card-box h2 { font-size: 22px; margin: 0 0 12px 0; color: var(--text-main); font-weight: bold; }
        .wishlist-card-box p { font-size: 14px; color: var(--text-muted); margin: 0 0 30px 0; text-align: center; max-width: 500px; line-height: 1.6; }

        .btn-start-shopping {
            background-color: var(--gold-color); color: white; border: none; padding: 12px 35px;
            font-size: 15px; font-weight: bold; border-radius: 8px; cursor: pointer;
            display: inline-flex; align-items: center; gap: 10px; text-decoration: none; transition: all 0.3s;
        }
        .btn-start-shopping:hover { background-color: #946f19; transform: translateY(-2px); }

        /* --- تصميم السلة الجانبية الفاخرة المدمجة (Drawer Cart) --- */
        .side-cart-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.4); z-index: 2000; display: none; }
        .side-cart-overlay.active { display: block; }
        .side-cart { position: fixed; top: 0; bottom: 0; width: 380px; max-width: 100%; background-color: var(--bg-container); z-index: 2001; box-shadow: -5px 0 25px rgba(0,0,0,0.15); display: flex; flex-direction: column; transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
        html[dir="rtl"] .side-cart { right: 0; transform: translateX(100%); }
        html[dir="ltr"] .side-cart { left: 0; transform: translateX(-100%); }
        .side-cart.active { transform: translateX(0) !important; }
        .cart-header { padding: 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; }
        .cart-header h2 { font-size: 18px; margin: 0; display: flex; align-items: center; gap: 8px; color: var(--text-main); }
        .cart-header .close-btn { font-size: 24px; cursor: pointer; color: var(--text-muted); }
        .cart-title-count { background: var(--gold-color); color: white; border-radius: 50%; width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; }
        .cart-body { flex: 1; overflow-y: auto; padding: 20px; }
        .empty-view { text-align: center; padding: 60px 10px; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 70%; }
        .empty-view .icon-circle { width: 90px; height: 90px; background-color: rgba(182, 138, 35, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 35px; color: var(--gold-color); margin-bottom: 20px; }
        .empty-view h3 { font-size: 18px; margin: 0 0 10px 0; color: var(--text-main); }
        .empty-view p { font-size: 13px; color: var(--text-muted); margin: 0 0 25px 0; line-height: 1.6; }
        .btn-shop-now { background-color: var(--gold-color); color: white; border: none; padding: 12px 30px; border-radius: 25px; font-weight: bold; cursor: pointer; }
        .cart-item-row { display: flex; align-items: center; gap: 12px; padding: 15px 0; border-bottom: 1px solid var(--border-color); }
        .cart-item-row img { width: 65px; height: 65px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color); }
        .item-details { flex: 1; text-align: initial; }
        .item-details h4 { margin: 0 0 5px 0; font-size: 14px; color: var(--text-main); }
        .item-details .price { color: var(--gold-color); font-weight: bold; font-size: 14px; }
        .quantity-wrapper { display: flex; align-items: center; border: 1px solid var(--border-color); border-radius: 6px; overflow: hidden; height: 32px; }
        .qty-btn { background: transparent; border: none; width: 30px; height: 100%; font-weight: bold; cursor: pointer; color: var(--gold-color); }
        .qty-btn:hover { background-color: var(--border-color); }
        .qty-input { width: 35px; text-align: center; border: none; outline: none; font-size: 13px; font-weight: bold; color: var(--text-main); background: transparent; }
        .cart-footer { padding: 20px; border-top: 1px solid var(--border-color); background: var(--bg-container); }
        .coupon-btn { display: flex; align-items: center; gap: 8px; color: var(--gold-color); font-size: 13px; font-weight: 600; cursor: pointer; margin-bottom: 15px; text-align: initial; }
        .summary-line { display: flex; justify-content: space-between; font-size: 14px; color: var(--text-muted); margin-bottom: 8px; }
        .summary-line.total-line { font-size: 16px; font-weight: bold; color: var(--text-main); border-top: 1px solid var(--border-color); padding-top: 10px; margin-top: 10px; }
        .btn-checkout-action { background-color: var(--gold-color); color: white; width: 100%; border: none; padding: 14px; border-radius: 8px; font-weight: bold; font-size: 15px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 10px; }
        .btn-view-bag { background-color: transparent; color: var(--gold-color); width: 100%; border: 1px solid var(--border-color); padding: 12px; border-radius: 8px; font-weight: bold; font-size: 14px; cursor: pointer; text-align: center; text-decoration: none; display: block; box-sizing: border-box; }
        .btn-view-bag:hover { background-color: rgba(182, 138, 35, 0.05); }

        /* --- تنسيقات الفوتر السفلي (Footer) --- */
        .site-footer { border-top: 1px solid var(--border-color); padding: 40px 20px 20px 20px; text-align: center; background-color: var(--bg-primary); }
        .footer-logo { width: 100px; height: auto; margin-bottom: 15px; }
        .footer-company-name { font-size: 24px; font-weight: bold; color: var(--text-main); margin: 0 0 15px 0; }
        .footer-info-text { font-size: 15px; color: var(--text-muted); margin: 8px 0; }
        .footer-social-links { display: flex; justify-content: center; gap: 15px; margin: 25px 0; }
        .footer-social-links a { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; font-size: 18px; transition: transform 0.2s; }
        .footer-social-links a:hover { transform: scale(1.1); }
        .social-whatsapp { background-color: #25D366; }
        .social-facebook { background-color: #1877F2; }
        .social-instagram { background-color: #E1306C; }
        .footer-copyright { font-size: 14px; color: var(--text-muted); border-top: 1px solid rgba(235, 220, 197, 0.5); padding-top: 15px; margin-top: 20px; line-height: 1.6; }
    </style>
</head>
<body>

<!-- ================= الشريط العلوي الكامل المتفاعل (Header) ================= -->
<header>
    <div class="right-header">
        <a href="index.php" class="logo-area">
            <img src="logo.png" alt="شعار شركة السيوري" class="logo-png-header">
        </a>
        <div class="nav-links">
            <a href="index.php"><?php echo $lang['nav_home']; ?></a>
            <a href="#"><?php echo $lang['nav_shop']; ?></a>
            <a href="#"><?php echo $lang['nav_categories']; ?></a>
            <a href="#"><?php echo $lang['nav_offers']; ?></a>
        </div>
    </div>

    <div class="search-container">
        <i class="fa fa-search"></i>
        <input type="text" placeholder="<?php echo $lang['search_placeholder']; ?>">
    </div>

    <div class="left-header">
        <div class="header-icons">
            
            <div class="lang-dropdown">
                <div class="lang-trigger" id="langTrigger">
                    <i class="fa-solid fa-globe"></i>
                    <span><?php echo $current_lang; ?></span>
                    <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
                </div>
                <div class="lang-menu" id="langMenu">
                    <div class="lang-title"><?php echo ($current_lang == 'US') ? 'Change Language' : (($current_lang == 'IL') ? 'שינוי שפה' : 'تغيير اللغة'); ?></div>
                    <div class="lang-option <?php echo ($current_lang == 'US') ? 'active' : ''; ?>" data-lang="US">
                        <span class="lang-check"><i class="fa-solid fa-check"></i></span>
                        <div class="lang-info"><span class="lang-name">English</span><span class="lang-sub">English</span></div><span class="lang-code">US</span>
                    </div>
                    <div class="lang-option <?php echo ($current_lang == 'SA') ? 'active' : ''; ?>" data-lang="SA">
                        <span class="lang-check"><i class="fa-solid fa-check"></i></span>
                        <div class="lang-info"><span class="lang-name">العربية</span><span class="lang-sub">Arabic</span></div><span class="lang-code">SA</span>
                    </div>
                    <div class="lang-option <?php echo ($current_lang == 'IL') ? 'active' : ''; ?>" data-lang="IL">
                        <span class="lang-check"><i class="fa-solid fa-check"></i></span>
                        <div class="lang-info"><span class="lang-name">עברית</span><span class="lang-sub">Hebrew</span></div><span class="lang-code">IL</span>
                    </div>
                </div>
            </div>
            
            <button id="theme-toggle" aria-label="تبديل الوضع الليلي">
                <i id="theme-icon" class="fa-regular fa-moon"></i>
            </button>
            
            <a href="wishlist.php" style="color: var(--gold-color); text-decoration: none; display: flex; align-items: center;">
                <i class="fa-solid fa-heart"></i>
            </a>
            
            <div class="cart-icon-wrapper" id="openCartIcon">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="cart-badge">
                    <?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
                </span>
            </div>
        </div>
        
        <?php if(isset($_SESSION['user_name'])): ?>
            <span class="btn-login" style="background-color: var(--border-color); color: var(--text-main);"><?php echo $lang['welcome'] . $_SESSION['user_name']; ?></span>
        <?php else: ?>
            <a href="login.php" class="btn-login"><?php echo $lang['login']; ?></a>
        <?php endif; ?>
    </div>
</header>

<!-- ================= محتوى الصفحة الرئيسي للمفضلة ================= -->
<div class="wishlist-container">
    <div class="breadcrumbs">
        <a href="index.php"><?php echo $lang['breadcrumb_home']; ?></a>
        <i class="fa-solid <?php echo ($lang['dir'] == 'rtl') ? 'fa-chevron-left' : 'fa-chevron-right'; ?>"></i>
        <span style="color: var(--text-main); font-weight: 500;"><?php echo $lang['breadcrumb_current']; ?></span>
    </div>

    <div class="wishlist-title-area">
        <h1><?php echo $lang['page_title']; ?></h1>
        <p><?php echo $lang['page_subtitle']; ?></p>
    </div>

    <div class="wishlist-card-box">
        <?php if (empty($wishlist_items)): ?>
            <div class="big-heart-icon"><i class="fa-regular fa-heart"></i></div>
            <h2><?php echo $lang['empty_title']; ?></h2>
            <p><?php echo $lang['empty_desc']; ?></p>
            <a href="index.php" class="btn-start-shopping">
                <i class="fa-solid fa-bag-shopping"></i> <?php echo $lang['btn_shop']; ?>
            </a>
        <?php else: ?>
            <div style="width: 100%; text-align: center; color: var(--text-muted);">سيتم عرض المنتجات المفضلة هنا...</div>
        <?php endif; ?>
    </div>
</div>

<!-- ================= السلة الجانبية التفاعلية (Drawer) ================= -->
<div class="side-cart-overlay" id="cartOverlay"></div>
<div class="side-cart" id="sideCartDrawer">
    <div class="cart-header">
        <span class="close-btn" id="closeCartIcon">&times;</span>
        <h2>
            <?php echo ($current_lang == 'US') ? 'My Cart' : (($current_lang == 'IL') ? 'הסל שלי' : 'سلتي'); ?>
            <span class="cart-title-count">
                <?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
            </span>
        </h2>
    </div>
    <div class="cart-body">
        <div class="empty-view">
            <div class="icon-circle"><i class="fa-solid fa-bag-shopping"></i></div>
            <h3><?php echo ($current_lang == 'US') ? 'Your cart is empty' : (($current_lang == 'IL') ? 'עגלת הקניות ריקה' : 'سلة التسوق فارغة'); ?></h3>
            <p><?php echo ($current_lang == 'US') ? 'Looks like you haven\'t added anything yet.' : 'يبدو أنك لم تضف أي منتجات إلى سلتك بعد.'; ?></p>
            <button class="btn-shop-now" id="continueShoppingBtn"><?php echo ($current_lang == 'US') ? 'Continue Shopping' : 'متابعة التسوق'; ?></button>
        </div>
    </div>
</div>

<!-- ================= الفوتر السفلي الكامل ================= -->
<footer class="site-footer">
    <img src="logo.png" alt="شعار شركة السيوري" class="footer-logo" onerror="this.style.display='none'">
    <div class="footer-company-name">شركة السيوري أبناء عم</div>
    <div class="footer-info-text">إكسسوارات | شنط | نظارات</div>
    <div class="footer-info-text">تشكيلة أنيقة تناسب كل الأذواق <i class="fa-solid fa-gem" style="color: var(--gold-color); font-size:12px;"></i></div>
    <div class="footer-info-text"><i class="fa-solid fa-store" style="color: var(--gold-color);"></i> جملة فقط</div>
    <div class="footer-info-text"><i class="fa-solid fa-truck" style="color: var(--gold-color);"></i> توصيل لجميع المناطق</div>
    <div class="footer-info-text" dir="ltr"><i class="fa-solid fa-phone" style="color: var(--gold-color);"></i> 0599989361</div>

    <div class="footer-social-links">
        <a href="https://wa.me/972599989361" target="_blank" class="social-whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
        <a href="#" target="_blank" class="social-facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" target="_blank" class="social-instagram"><i class="fa-brands fa-instagram"></i></a>
    </div>

    <div class="footer-copyright">
        © 2026 شركة السيوري أبناء عم <br>
        تم التطوير بواسطة masa dana
    </div>
</footer>

<!-- ================= الجافا سكريبت الخاصة بتشغيل الشريط والسلة ================= -->
<script>
// الوضع الليلي
const themeToggleBtn = document.getElementById('theme-toggle');
const themeIcon = document.getElementById('theme-icon');
const savedTheme = localStorage.getItem('theme') || 'light';
document.documentElement.setAttribute('data-theme', savedTheme);
themeIcon.className = (savedTheme === 'dark') ? 'fa-solid fa-sun' : 'fa-regular fa-moon';

themeToggleBtn.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    let newTheme = (currentTheme === 'light') ? 'dark' : 'light';
    themeIcon.className = (newTheme === 'dark') ? 'fa-solid fa-sun' : 'fa-regular fa-moon';
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
});

// قائمة اللغات المنسدلة
const langTrigger = document.getElementById('langTrigger');
const langMenu = document.getElementById('langMenu');
langTrigger.addEventListener('click', (e) => { e.stopPropagation(); langMenu.classList.toggle('show'); });
document.addEventListener('click', () => { langMenu.classList.remove('show'); });
document.querySelectorAll('.lang-option').forEach(option => {
    option.addEventListener('click', function() {
        window.location.href = window.location.pathname + '?lang=' + this.getAttribute('data-lang');
    });
});

// فتح وإغلاق السلة الجانبية
const sideCartDrawer = document.getElementById('sideCartDrawer');
const cartOverlay = document.getElementById('cartOverlay');
const openCartIcon = document.getElementById('openCartIcon');
const closeCartIcon = document.getElementById('closeCartIcon');
const continueShoppingBtn = document.getElementById('continueShoppingBtn');

function openCart() { sideCartDrawer.classList.add('active'); cartOverlay.classList.add('active'); }
function closeCart() { sideCartDrawer.classList.remove('active'); cartOverlay.classList.remove('active'); }

if(openCartIcon) openCartIcon.addEventListener('click', openCart);
if(closeCartIcon) closeCartIcon.addEventListener('click', closeCart);
if(cartOverlay) cartOverlay.addEventListener('click', closeCart);
if(continueShoppingBtn) continueShoppingBtn.addEventListener('click', closeCart);
</script>

</body>
</html>