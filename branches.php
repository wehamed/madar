<?php
/**
 * branches.php — صفحة فروعنا
 */
$page_title = 'فروعنا';
$page_description = 'فروع شركة الاتحاد للمقاولات والإنشاءات في الرياض، جدة، الدمام، نجران، جازان، وأبها — عناوين وأرقام تواصل وخرائط.';
$current_page = 'branches';
include 'includes/header.php';

$branches = C('branches.items', []);
?>
<main>
    <!-- 1) Page Header + Breadcrumb -->
    <section class="page-header">
        <div class="container">
            <h1>فروعنا</h1>
            <nav aria-label="مسار التنقل">
                <ol class="breadcrumb">
                    <li><a href="index.php">الرئيسية</a></li>
                    <li aria-current="page">فروعنا</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- 2) شبكة بطاقات الفروع -->
    <section class="section-pad">
        <div class="container">
            <div class="branches-grid">
                <?php foreach ($branches as $b): ?>
                <article class="branch-card" data-reveal="fade-up">
                    <span class="branch-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                    </span>
                    <div class="branch-body">
                        <h2 class="branch-city"><?php echo htmlspecialchars($b['city'], ENT_QUOTES, 'UTF-8'); ?><?php if (!empty($b['badge'])): ?> <span class="branch-badge"><?php echo htmlspecialchars($b['badge'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?></h2>
                        <p class="branch-address"><?php echo htmlspecialchars($b['address'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <p class="branch-phone">هاتف: <a href="<?php echo htmlspecialchars($b['phone_href'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($b['phone'], ENT_QUOTES, 'UTF-8'); ?></a></p>
                        <a class="branch-map-link" href="<?php echo htmlspecialchars($b['map_link'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">عرض على الخريطة ↗</a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 3) خريطة الفرع الرئيسي (الرياض) -->
    <section class="section-pad" style="padding-top: 0;">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">موقعنا</span>
                <h2>الفرع الرئيسي — الرياض</h2>
            </div>
            <div class="branch-map-wrap" data-reveal="fade-up">
                <iframe
                    src="<?php echo htmlspecialchars(C('site.map_embed'), ENT_QUOTES, 'UTF-8'); ?>"
                    title="خريطة موقع الفرع الرئيسي لشركة الاتحاد للمقاولات في الرياض"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
