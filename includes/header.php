<?php
/**
 * header.php — هيدر قابل لإعادة الاستخدام (RTL عربي)
 * يجب تعريف المتغير $current_page في بداية كل صفحة قبل الـ include.
 *
 * هيكل التنقل (مسطّح — بلا قوائم منسدلة):
 *  - الرئيسية  → index.php
 *  - عن الشركة → about.php#who-we-are (تتضمّن قصة الشركة + شهاداتها)
 *  - مشاريعنا  → projects.php
 *  - فروعنا    → branches.php
 *  - اتصل بنا  → contact.php (تتضمّن أيضًا قسم التوظيف)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
require_once __DIR__ . '/content.php';

// كل عنصر: رابط صفحة عادية، يُحدَّد نشطه عبر 'key'
$nav_items = [
    ['label' => 'الرئيسية', 'file' => 'index.php',               'key' => 'home'],
    ['label' => 'عن الشركة', 'file' => 'about.php#who-we-are',     'key' => 'about'],
    ['label' => 'مشاريعنا', 'file' => 'projects.php',             'key' => 'projects'],
    ['label' => 'فروعنا',   'file' => 'branches.php',             'key' => 'branches'],
    ['label' => 'اتصل بنا', 'file' => 'contact.php',              'key' => 'contact'],
];

// تحديد الصفحة النشطة (نطابق حسب المفتاح الصريح فقط)
$current = isset($current_page) ? $current_page : '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>document.documentElement.classList.add('js');</script>
    <title><?php echo isset($page_title) ? $page_title . ' | شركة الاتحاد للمقاولات والإنشاءات' : 'شركة الاتحاد للمقاولات والإنشاءات'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'شركة الاتحاد للمقاولات والإنشاءات — مقاولات عامة، صيانة مباني ومرافق، ومشاريع بنية تحتية في المملكة العربية السعودية.'; ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- تحميل الخطوط دون حجب الرسم الأولي (يُفعَّل بعد التحميل، مع بديل للـ no-JS) -->
    <link rel="stylesheet" media="print" onload="this.media='all'"
          href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600&display=swap">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600&display=swap"></noscript>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="<?php echo htmlspecialchars(C('site.favicon', 'assets/images/favicon.svg'), ENT_QUOTES, 'UTF-8'); ?>" sizes="any" type="image/svg+xml">
    <noscript><style>[data-reveal]{opacity:1!important;transform:none!important}</style></noscript>
</head>
<body>
    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a class="brand" href="index.php" aria-label="الصفحة الرئيسية — شركة الاتحاد للمقاولات والإنشاءات">
                <?php if (C('site.logo')): ?>
                <img class="brand-logo" src="<?php echo htmlspecialchars(C('site.logo'), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars(C('site.brand'), ENT_QUOTES, 'UTF-8'); ?>" width="160" height="40" decoding="async">
                <?php else: ?>
                <span class="brand-mark" aria-hidden="true"></span>
                <?php endif; ?>
                <span class="brand-text"><?php echo htmlspecialchars(C('site.brand'), ENT_QUOTES, 'UTF-8'); ?><small><?php echo htmlspecialchars(C('site.brand_sub'), ENT_QUOTES, 'UTF-8'); ?></small></span>
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="فتح أو إغلاق القائمة" aria-expanded="false" aria-controls="primaryNav">
                <span></span><span></span><span></span>
            </button>

            <nav class="primary-nav" id="primaryNav" aria-label="التنقل الرئيسي">
                <ul>
                    <?php foreach ($nav_items as $item): ?>
                        <?php $isActive = ($current === $item['key']); ?>
                        <li>
                            <a href="<?php echo $item['file']; ?>"
                               class="<?php echo $isActive ? 'active' : ''; ?>"
                               <?php echo $isActive ? 'aria-current="page"' : ''; ?>>
                                <?php echo $item['label']; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </header>
