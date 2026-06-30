<?php
include 'db.php';
session_start();

// 1. تحديد اللغة الافتراضية أو جلبها إذا اختارها المستخدم
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'SA'; // الافتراضي عربي (SA)

// 2. مصفوفة الترجمات للنصوص الثابتة في الصفحة
$languages = [
    'SA' => [
        'dir' => 'rtl',
        'title' => 'شركة السيوري أبناء عم | متجر الجملة',
        'search_placeholder' => 'البحث عن المنتجات...',
        'nav_home' => 'الرئيسية',
        'nav_shop' => 'المتجر',
        'nav_categories' => 'الفئات',
        'nav_offers' => 'العروض',
        'all_cats' => 'جميع الفئات',
        'footer_desc' => 'إكسسوارات | شنط | نظارات',
        'footer_sub' => 'تشكيلة أنيقة تناسب كل الأذواق',
        'footer_wholesale' => 'جملة فقط',
        'footer_delivery' => 'توصيل لجميع المناطق',
        'login' => 'تسجيل الدخول',
        'welcome' => 'مرحباً، ',
    ],
    'US' => [
        'dir' => 'ltr',
        'title' => 'Al-Siyouri Sons Co. | Wholesale Store',
        'search_placeholder' => 'Search products...',
        'nav_home' => 'Home',
        'nav_shop' => 'Shop',
        'nav_categories' => 'Categories',
        'nav_offers' => 'Offers',
        'all_cats' => 'All Categories',
        'footer_desc' => 'Accessories | Bags | Glasses',
        'footer_sub' => 'Elegant collection to suit all tastes',
        'footer_wholesale' => 'Wholesale Only',
        'footer_delivery' => 'Delivery to all regions',
        'login' => 'Login',
        'welcome' => 'Welcome, ',
    ],
    'IL' => [
        'dir' => 'rtl',
        'title' => 'אל-סיורי ובניו | חנות סיטונאית',
        'search_placeholder' => 'חפש מוצרים...',
        'nav_home' => 'דף הבית',
        'nav_shop' => 'חנות',
        'nav_categories' => 'קטגוריות',
        'nav_offers' => 'מבצעים',
        'all_cats' => 'כל הקטגוריות',
        'footer_desc' => 'אקססוריז | תיקים | משקפיים',
        'footer_sub' => 'קולקציה אלגנטית המתאימה לכל טעם',
        'footer_wholesale' => 'סיטונאות בלבד',
        'footer_delivery' => 'משלוחים לכל האזורים',
        'login' => 'התחברות',
        'welcome' => 'שלום, ',
    ]
];

// قاموس مخصص لترجمة أسماء الفئات والأقسام ديناميكياً بناءً على الاسم العربي القادم من قاعدة البيانات
$category_translations = [
    'أظافر' => ['US' => 'Nails', 'IL' => 'ציפורניים'],
    'اكسسوارات' => ['US' => 'Accessories', 'IL' => 'אקססוריז'],
    'بكل' => ['US' => 'Hair Clips', 'IL' => 'סיכות שיער'],
    'جوارب' => ['US' => 'Socks', 'IL' => 'גרביים'],
    'جزادين' => ['US' => 'Purses', 'IL' => 'ארנקים'],
    'دبابيس' => ['US' => 'Pins', 'IL' => 'סיכות'],
    'ساعات' => ['US' => 'Watches', 'IL' => 'שעונים'],
    'شنط' => ['US' => 'Bags', 'IL' => 'תיקים'],
    'طواقي' => ['US' => 'Hats', 'IL' => 'כובעים'],
    'فراشي شعر' => ['US' => 'Hair Brushes', 'IL' => 'מברשות שיער'],
    'فراشي مكياج' => ['US' => 'Makeup Brushes', 'IL' => 'מברשות איפור'],
    'قشاطات' => ['US' => 'Belts', 'IL' => 'חגורות'],
    'ميداليات' => ['US' => 'Keychains', 'IL' => 'מחזיקי מפתחות'],
    'نظارات' => ['US' => 'Glasses', 'IL' => 'משקפיים']
];

// جلب نصوص اللغة الحالية المتفاعلة
$lang = $languages[$current_lang];

// جلب الأقسام الفعلية من قاعدة البيانات
$categories_result = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="<?php echo strtolower($current_lang); ?>" dir="<?php echo $lang['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['title']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* إعداد متغيرات الألوان للوضع الفاتح والداكن برمز شفافية RGBA للاستخدام في الهيدر */
        :root {
            --bg-primary: #faf7f2;
            --bg-header: rgba(250, 247, 242, 0.85); /* شفاف بنسبة 85% مع تأثير Blur */
            --bg-container: #ffffff;
            --text-main: #3d3115;
            --text-muted: #6e6249;
            --border-color: #ebdcc5;
            --gold-color: #b68a23;
            --bg-shape: #c09632;
        }

        [data-theme="dark"] {
            --bg-primary: #1a150b;
            --bg-header: rgba(26, 21, 11, 0.85); /* شفاف بنسبة 85% في الوضع الليلي */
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
            margin: 0;
            padding: 0;
            color: var(--text-main);
            transition: background-color 0.3s ease, color 0.3s ease;
            padding-top: 90px; /* يعوض ارتفاع الهيدر الثابت حتى لا يختفي المحتوى تحته */
        }

        header {
            background-color: var(--bg-header);
            backdrop-filter: blur(10px); /* يضيف لمسة الزجاج المضبب الاحترافية */
            -webkit-backdrop-filter: blur(10px); /* لدعم متصفحات سmapping و نظام iOS */
            padding: 12px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.3s ease, border-color 0.3s ease;
            
            /* كود التثبيت في أعلى الشاشة */
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000; /* لضمان بقائه فوق كل العناصر والفئات */
        }

        .right-header {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .logo-area {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .logo-png-header {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .nav-links {
            display: flex;
            gap: 25px;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: color 0.3s;
        }

        .nav-links a:hover, .nav-links a.active {
            color: var(--gold-color);
        }

        .search-container {
            flex: 0 1 420px;
            position: relative;
            margin: 0 30px;
        }

        .search-container input {
            width: 100%;
            padding: 12px 40px 12px 15px;
            background-color: var(--bg-container);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
            color: var(--text-main);
            outline: none;
            transition: all 0.3s ease;
        }

        html[dir="rtl"] .search-container i { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
        html[dir="ltr"] .search-container i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
        html[dir="ltr"] .search-container input { padding: 12px 15px 12px 40px; }

        .left-header {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .header-icons {
            display: flex;
            gap: 20px;
            color: var(--text-muted);
            font-size: 18px;
            align-items: center;
        }

        .header-icons i:hover {
            color: var(--gold-color);
        }

        #theme-toggle {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 18px;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.3s;
            outline: none;
        }
        #theme-toggle:hover {
            color: var(--gold-color);
        }

        .lang-dropdown {
            position: relative;
            display: inline-block;
        }

        .lang-trigger {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: bold;
            color: var(--text-muted);
            cursor: pointer;
            user-select: none;
            transition: color 0.3s;
        }

        .lang-trigger:hover {
            color: var(--gold-color);
        }

        .lang-trigger span {
            font-size: 12px;
        }

        .lang-menu {
            position: absolute;
            top: calc(100% + 15px);
            width: 240px;
            background-color: var(--bg-container);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            padding: 15px 10px;
            z-index: 1000;
            display: none;
        }

        html[dir="rtl"] .lang-menu { right: 0; direction: rtl; text-align: right; }
        html[dir="ltr"] .lang-menu { left: 0; direction: ltr; text-align: left; }

        .lang-menu.show {
            display: block;
        }

        .lang-title {
            font-size: 13px;
            font-weight: bold;
            color: var(--text-muted);
            padding: 0 10px 12px 10px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 8px;
        }

        .lang-option {
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            gap: 12px;
        }

        .lang-option:hover {
            background-color: var(--bg-primary);
        }

        .lang-option.active {
            background-color: var(--bg-primary);
            border: 1px solid var(--border-color);
        }

        .lang-option .lang-check {
            width: 16px;
            color: var(--gold-color);
            visibility: hidden;
            font-size: 12px;
        }

        .lang-option.active .lang-check {
            visibility: visible;
        }

        .lang-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .lang-option .lang-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
        }

        .lang-option.active .lang-name {
            color: var(--gold-color);
        }

        .lang-option .lang-sub {
            font-size: 11px;
            color: var(--text-muted);
        }

        .lang-code {
            font-size: 14px;
            font-weight: bold;
            color: var(--text-main);
        }

        .btn-login {
            background-color: var(--gold-color);
            color: white;
            border: none;
            padding: 0 24px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s, color 0.3s;
            white-space: nowrap;
        }

        .btn-login:hover {
            background-color: #946f19;
        }

        .section-header {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto 30px auto;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            font-weight: bold;
            color: var(--text-main);
        }
        html[dir="rtl"] .section-header { justify-content: flex-end; flex-direction: row-reverse; }
        html[dir="ltr"] .section-header { justify-content: flex-start; }

        .section-header i {
            color: var(--gold-color);
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 30px 20px;
            width: 90%;
            max-width: 1200px;
            margin: 0 auto 60px auto;
        }

        @media (max-width: 992px) { .categories-grid { grid-template-columns: repeat(4, 1fr); } }
        @media (max-width: 600px) { .categories-grid { grid-template-columns: repeat(2, 1fr); } }

        .category-item {
            text-align: center;
            text-decoration: none;
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .category-wrapper {
            position: relative;
            width: 130px;
            height: 130px;
            margin-bottom: 15px;
        }

        .category-bg-shape {
            position: absolute;
            bottom: 5px;
            left: 5%;
            width: 90%;
            height: 90%;
            background-color: var(--bg-shape);
            border-radius: 42% 58% 70% 30% / 45% 45% 55% 55%;
            z-index: 1;
            opacity: 0.95;
            transition: transform 0.3s, background-color 0.3s;
        }

        .category-item img {
            position: absolute;
            top: -10px; 
            left: 50%;
            transform: translateX(-50%);
            width: 110px;
            height: 110px;
            object-fit: contain; 
            z-index: 2;
            transition: transform 0.3s ease;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.12));
        }

        .category-item:hover img {
            transform: translateX(-50%) scale(1.08) translateY(-5px);
        }

        .category-item p {
            margin: 5px 0 0 0;
            font-weight: 600;
            font-size: 15px;
            color: var(--text-main);
        }

        footer {
            background-color: var(--bg-header);
            border-top: 1px solid var(--border-color);
            padding: 50px 20px 20px 20px;
            text-align: center;
            margin-top: 80px;
            transition: all 0.3s ease;
        }

        .logo-png-footer {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        footer h2 {
            font-size: 22px;
            color: var(--text-main);
            margin: 0 0 15px 0;
            font-weight: bold;
        }

        .footer-info {
            list-style: none;
            padding: 0;
            margin: 0 auto 25px auto;
            max-width: 400px;
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.8;
        }

        .footer-info li {
            margin-bottom: 8px;
        }

        .footer-info i {
            color: var(--gold-color);
        }
        html[dir="rtl"] .footer-info i { margin-left: 8px; }
        html[dir="ltr"] .footer-info i { margin-right: 8px; }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .social-icons a {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-decoration: none;
            font-size: 16px;
            transition: opacity 0.3s;
        }

        .social-icons .instagram { background-color: #ea4c89; }
        .social-icons .facebook { background-color: #3b5998; }
        .social-icons .whatsapp { background-color: #25d366; }
        .social-icons a:hover { opacity: 0.85; }

        .copyright-area {
            border-top: 1px solid var(--border-color);
            padding-top: 20px;
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* --- تصميم السلة الجانبية الفاخرة المدمجة (Drawer Cart) --- */
        .side-cart-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.4); z-index: 2000;
            display: none; transition: opacity 0.3s ease;
        }
        .side-cart-overlay.active { display: block; }

        .side-cart {
            position: fixed; top: 0; bottom: 0; width: 380px; max-width: 100%;
            background-color: var(--bg-container); z-index: 2001;
            box-shadow: -5px 0 25px rgba(0,0,0,0.15);
            display: flex; flex-direction: column;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        /* اتجاه الفتح تلقائي حسب لغة اتجاه الصفحة */
        html[dir="rtl"] .side-cart { right: 0; transform: translateX(100%); }
        html[dir="ltr"] .side-cart { left: 0; transform: translateX(-100%); }
        html[dir="rtl"] .side-cart.active { transform: translateX(0); }
        html[dir="ltr"] .side-cart.active { transform: translateX(0); }

        .cart-header {
            padding: 20px; border-bottom: 1px solid var(--border-color);
            display: flex; justify-content: space-between; align-items: center;
        }
        .cart-header h2 { font-size: 18px; margin: 0; display: flex; align-items: center; gap: 8px; color: var(--text-main); }
        .cart-header .close-btn { font-size: 24px; cursor: pointer; color: var(--text-muted); }
        .cart-header .close-btn:hover { color: #c0392b; }

        .cart-title-count {
            background: var(--gold-color); color: white; border-radius: 50%;
            width: 22px; height: 22px; display: inline-flex; align-items: center;
            justify-content: center; font-size: 12px; font-weight: bold;
        }

        .cart-body { flex: 1; overflow-y: auto; padding: 20px; }

        /* ستايل السلة عندما تكون فارغة */
        .empty-view {
            text-align: center; padding: 60px 10px; display: flex;
            flex-direction: column; align-items: center; justify-content: center; height: 70%;
        }
        .empty-view .icon-circle {
            width: 90px; height: 90px; background-color: rgba(182, 138, 35, 0.1);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 35px; color: var(--gold-color); margin-bottom: 20px;
        }
        .empty-view h3 { font-size: 18px; margin: 0 0 10px 0; color: var(--text-main); }
        .empty-view p { font-size: 13px; color: var(--text-muted); margin: 0 0 25px 0; line-height: 1.6; }
        .btn-shop-now {
            background-color: var(--gold-color); color: white; border: none;
            padding: 12px 30px; border-radius: 25px; font-weight: bold; cursor: pointer;
        }

        /* ستايل صفوف المنتجات بداخل السلة */
        .cart-item-row {
            display: flex; align-items: center; gap: 12px;
            padding: 15px 0; border-bottom: 1px solid var(--border-color);
        }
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

        .btn-checkout-action {
            background-color: var(--gold-color); color: white; width: 100%; border: none;
            padding: 14px; border-radius: 8px; font-weight: bold; font-size: 15px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 10px;
        }
        .btn-view-bag {
            background-color: transparent; color: var(--gold-color); width: 100%; border: 1px solid var(--border-color);
            padding: 12px; border-radius: 8px; font-weight: bold; font-size: 14px; cursor: pointer; text-align: center; text-decoration: none; display: block; box-sizing: border-box;
        }
        .btn-view-bag:hover { background-color: rgba(182, 138, 35, 0.05); }

        .cart-icon-wrapper { position: relative; cursor: pointer; display: flex; align-items: center; }
        .cart-badge {
            position: absolute; top: -8px; right: -10px;
            background-color: var(--gold-color); color: white;
            font-size: 11px; font-weight: bold; padding: 2px 6px;
            border-radius: 50%;
        }
        html[dir="ltr"] .cart-badge { left: -10px; right: auto; }
    </style>
</head>
<body>

<header>
    <div class="right-header">
        <a href="index.php" class="logo-area">
            <img src="logo.png" alt="شعار شركة السيوري" class="logo-png-header">
        </a>
        <div class="nav-links">
            <a href="index.php" class="active"><?php echo $lang['nav_home']; ?></a>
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
                    <span id="current-lang-text"><?php echo $current_lang; ?></span>
                    <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
                </div>
                <div class="lang-menu" id="langMenu">
                    <div class="lang-title"><?php echo ($current_lang == 'US') ? 'Change Language' : (($current_lang == 'IL') ? 'שינוי שפה' : 'تغيير اللغة'); ?></div>
                    
                    <div class="lang-option <?php echo ($current_lang == 'US') ? 'active' : ''; ?>" data-lang="US">
                        <span class="lang-check"><i class="fa-solid fa-check"></i></span>
                        <div class="lang-info">
                            <span class="lang-name">English</span>
                            <span class="lang-sub">English</span>
                        </div>
                        <span class="lang-code">US</span>
                    </div>

                    <div class="lang-option <?php echo ($current_lang == 'SA') ? 'active' : ''; ?>" data-lang="SA">
                        <span class="lang-check"><i class="fa-solid fa-check"></i></span>
                        <div class="lang-info">
                            <span class="lang-name">العربية</span>
                            <span class="lang-sub">Arabic</span>
                        </div>
                        <span class="lang-code">SA</span>
                    </div>

                    <div class="lang-option <?php echo ($current_lang == 'IL') ? 'active' : ''; ?>" data-lang="IL">
                        <span class="lang-check"><i class="fa-solid fa-check"></i></span>
                        <div class="lang-info">
                            <span class="lang-name">עברית</span>
                            <span class="lang-sub">Hebrew</span>
                        </div>
                        <span class="lang-code">IL</span>
                    </div>
                </div>
            </div>
            
            <button id="theme-toggle" aria-label="تبديل الوضع الليلي">
                <i id="theme-icon" class="fa-regular fa-moon"></i>
            </button>
            
            <!-- تم تعديل أيقونة القلب هنا لتوجيه المستخدم إلى صفحة المفضلة بشكل مباشر وكامل -->
            <a href="wishlist.php" style="color: inherit; text-decoration: none; display: flex; align-items: center;">
                <i class="fa-regular fa-heart"></i>
            </a>
            
            <div class="cart-icon-wrapper" id="openCartIcon">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="cart-badge" id="navCartCount">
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

<div class="section-header">
    <i class="fa-solid fa-table-cells-large"></i>
    <span><?php echo $lang['all_cats']; ?></span>
</div>

<div class="categories-grid">
    <?php
    if ($categories_result && $categories_result->num_rows > 0) {
        while($cat = $categories_result->fetch_assoc()) {
            $cat_img = !empty($cat['image']) ? 'uploads/'.$cat['image'] : 'https://via.placeholder.com/110';
            
            $cat_name = $cat['name'];
            
            if ($current_lang !== 'SA' && isset($category_translations[$cat_name][$current_lang])) {
                $cat_name = $category_translations[$cat_name][$current_lang];
            }

            echo "
            <a href='?cat_id=".$cat['id']."' class='category-item'>
                <div class='category-wrapper'>
                    <div class='category-bg-shape'></div>
                    <img src='".$cat_img."' alt='".$cat_name."'>
                </div>
                <p>".$cat_name."</p>
            </a>";
        }
    }
    ?>
</div>

<div class="side-cart-overlay" id="cartOverlay"></div>
<div class="side-cart" id="sideCartDrawer">
    <div class="cart-header">
        <span class="close-btn" id="closeCartIcon">&times;</span>
        <h2>
            <?php echo ($current_lang == 'US') ? 'My Cart' : (($current_lang == 'IL') ? 'הסל שלי' : 'سلتي'); ?>
            <span class="cart-title-count" id="drawerCartCount">
                <?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
            </span>
        </h2>
    </div>

    <div class="cart-body" id="cartBodyContent">
        <?php if (empty($_SESSION['cart'])): ?>
            <div class="empty-view">
                <div class="icon-circle">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <h3><?php echo ($current_lang == 'US') ? 'Your cart is empty' : (($current_lang == 'IL') ? 'עגלת הקניות ריקה' : 'سلة التسوق فارغة'); ?></h3>
                <p><?php echo ($current_lang == 'US') ? 'Looks like you haven\'t added anything yet.' : (($current_lang == 'IL') ? 'נראה שלא הוספת מוצרים עדיין.' : 'يبدو أنك لم تضف أي منتجات إلى سلتك بعد. ابدأ التسوق لملئها!'); ?></p>
                <button class="btn-shop-now" id="continueShoppingBtn"><?php echo ($current_lang == 'US') ? 'Continue Shopping' : (($current_lang == 'IL') ? 'המשך בקניות' : 'متابعة التسوق'); ?></button>
            </div>
        <?php else: ?>
            <div class="cart-items-list">
                <?php 
                $ids = implode(',', array_keys($_SESSION['cart']));
                $cart_query = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
                $subtotal = 0;

                if($cart_query && $cart_query->num_rows > 0):
                    while($item = $cart_query->fetch_assoc()): 
                        $qty = $_SESSION['cart'][$item['id']];
                        $item_total = $item['price'] * $qty;
                        $subtotal += $item_total;
                        $img = !empty($item['image']) ? 'uploads/'.$item['image'] : 'https://via.placeholder.com/65';
                    ?>
                        <div class="cart-item-row">
                            <img src="<?php echo $img; ?>" alt="">
                            <div class="item-details">
                                <h4><?php echo $item['name']; ?></h4>
                                <span class="price">₪<?php echo number_format($item['price'], 2); ?></span>
                            </div>
                            <div class="quantity-wrapper">
                                <button class="qty-btn" onclick="updateQty(<?php echo $item['id']; ?>, 'minus')">-</button>
                                <input type="text" class="qty-input" value="<?php echo $qty; ?>" readonly>
                                <button class="qty-btn" onclick="updateQty(<?php echo $item['id']; ?>, 'plus')">+</button>
                            </div>
                        </div>
                    <?php 
                    endwhile;
                endif; 
                ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($_SESSION['cart'])): ?>
        <div class="cart-footer" id="cartFooterSummary">
            <div class="coupon-btn">
                <i class="fa-solid fa-tags"></i> <?php echo ($current_lang == 'US') ? 'Apply Coupon' : (($current_lang == 'IL') ? 'החל קופון' : 'تطبيق الكوبون'); ?>
            </div>
            <div class="summary-line">
                <span><?php echo ($current_lang == 'US') ? 'Subtotal' : (($current_lang == 'IL') ? 'סיכום ביניים' : 'المجموع الفرعي'); ?></span>
                <span>₪<?php echo number_format($subtotal, 2); ?></span>
            </div>
            <div class="summary-line total-line">
                <span><?php echo ($current_lang == 'US') ? 'Total' : (($current_lang == 'IL') ? 'סך הכל' : 'الإجمالي'); ?></span>
                <span style="color: var(--gold-color);">₪<?php echo number_format($subtotal, 2); ?></span>
            </div>
            
            <button class="btn-checkout-action">
                <?php echo ($current_lang == 'US') ? 'Proceed to Checkout' : (($current_lang == 'IL') ? 'המשך לתשלום' : 'إتمام الشراء'); ?>
            </button>
            <a href="cart_full.php" class="btn-view-bag"><?php echo ($current_lang == 'US') ? 'View Cart' : (($current_lang == 'IL') ? 'צפה בסל' : 'عرض السلة الكاملة'); ?></a>
        </div>
    <?php endif; ?>
</div>

<footer>
    <img src="logo.png" alt="شعار شركة السيوري" class="logo-png-footer">
    <h2><?php echo ($current_lang == 'US') ? 'Al-Siyouri Sons Co.' : (($current_lang == 'IL') ? 'חברת אל-סיורי ובניו' : 'شركة السيوري أبناء عم'); ?></h2>
    
    <ul class="footer-info">
        <li><?php echo $lang['footer_desc']; ?></li>
        <li><?php echo $lang['footer_sub']; ?> <i class="fa-solid fa-ring"></i></li>
        <li><?php echo $lang['footer_wholesale']; ?> <i class="fa-solid fa-store"></i></li>
        <li><?php echo $lang['footer_delivery']; ?> <i class="fa-solid fa-truck"></i></li>
        <li>0599989361 <i class="fa-solid fa-phone"></i></li>
    </ul>

    <div class="social-icons">
        <a href="#" class="instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" class="facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" class="whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
    </div>

    <div class="copyright-area">
        © 2026 <?php echo ($current_lang == 'US') ? 'Al-Siyouri Sons Co.' : (($current_lang == 'IL') ? 'חברת אל-סיורי ובניו' : 'شركة السيوري أبناء عم'); ?><br>
        تم التطوير بواسطة masa dana
    </div>
</footer>

<script>
const themeToggleBtn = document.getElementById('theme-toggle');
const themeIcon = document.getElementById('theme-icon');

const savedTheme = localStorage.getItem('theme') || 'light';
document.documentElement.setAttribute('data-theme', savedTheme);

if (savedTheme === 'dark') {
    themeIcon.className = 'fa-solid fa-sun';
} else {
    themeIcon.className = 'fa-regular fa-moon';
}

themeToggleBtn.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    let newTheme = 'light';
    if (currentTheme === 'light') {
        newTheme = 'dark';
        themeIcon.className = 'fa-solid fa-sun';
    } else {
        newTheme = 'light';
        themeIcon.className = 'fa-regular fa-moon';
    }
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
});

const langTrigger = document.getElementById('langTrigger');
const langMenu = document.getElementById('langMenu');
const langOptions = document.querySelectorAll('.lang-option');

langTrigger.addEventListener('click', (e) => {
    e.stopPropagation();
    langMenu.classList.toggle('show');
});

document.addEventListener('click', () => {
    langMenu.classList.remove('show');
});

langOptions.forEach(option => {
    option.addEventListener('click', function() {
        const langCode = this.getAttribute('data-lang');
        window.location.href = window.location.pathname + '?lang=' + langCode;
    });
});

const sideCartDrawer = document.getElementById('sideCartDrawer');
const cartOverlay = document.getElementById('cartOverlay');
const openCartIcon = document.getElementById('openCartIcon');
const closeCartIcon = document.getElementById('closeCartIcon');
const continueShoppingBtn = document.getElementById('continueShoppingBtn');

function openCart() {
    sideCartDrawer.classList.add('active');
    cartOverlay.classList.add('active');
}
function closeCart() {
    sideCartDrawer.classList.remove('active');
    cartOverlay.classList.remove('active');
}

if(openCartIcon) openCartIcon.addEventListener('click', openCart);
if(closeCartIcon) closeCartIcon.addEventListener('click', closeCart);
if(cartOverlay) cartOverlay.addEventListener('click', closeCart);
if(continueShoppingBtn) continueShoppingBtn.addEventListener('click', closeCart);

function updateQty(productId, action) {
    fetch(`update_cart_ajax.php?id=${productId}&action=${action}`)
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            window.location.href = window.location.pathname + '?open_cart=1';
        }
    });
}

const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('open_cart') === '1') {
    openCart();
    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>

</body>
</html>