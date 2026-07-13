<?php
/**
 * about.php — صفحة معلومات عنا
 */
$page_title = 'معلومات عنا';
$page_description = 'تعرف على شركة الاتحاد للمقاولات والإنشاءات: قصتنا، رؤيتنا، رسالتنا، قيمنا، شهاداتنا واعتماداتنا، وإحصائيات إنجازاتنا.';
$current_page = 'about';
include 'includes/header.php';

$certs = C('about.certs', []);
$values = C('about.values', []);
$stats = C('about.stats', []);
?>
<main>
    <!-- 1) Page Header + Breadcrumb -->
    <section class="page-header">
        <div class="container">
            <h1>معلومات عنّا</h1>
            <nav aria-label="مسار التنقل">
                <ol class="breadcrumb">
                    <li><a href="index.php">الرئيسية</a></li>
                    <li aria-current="page">معلومات عنا</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- 2) من نحن (القصة + الشهادات والاعتمادات) -->
    <section class="section-pad" id="who-we-are" data-reveal="fade-up">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">من نحن</span>
                <h2>قصة شركة الاتحاد للمقاولات والإنشاءات</h2>
            </div>
            <p><?php echo htmlspecialchars(C('about.story_p1'), ENT_QUOTES, 'UTF-8'); ?></p>
            <p><?php echo htmlspecialchars(C('about.story_p2'), ENT_QUOTES, 'UTF-8'); ?></p>
            <p><?php echo htmlspecialchars(C('about.story_p3'), ENT_QUOTES, 'UTF-8'); ?></p>

            <!-- شهاداتنا واعتماداتنا (تُفتح في Lightbox) -->
            <div class="cert-block">
                <div class="section-head text-center cert-head">
                    <span class="eyebrow">شهاداتنا واعتماداتنا</span>
                    <h2>شهاداتنا واعتماداتنا</h2>
                </div>
                <div class="cert-grid">
                    <?php foreach ($certs as $i => $c): ?>
                    <figure class="cert-card" data-reveal="fade-up">
                        <button type="button" class="cert-trigger" data-lightbox
                                data-lb-title="<?php echo htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-lb-desc="<?php echo htmlspecialchars($c['desc'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-lb-index="<?php echo $i; ?>"
                                data-lb-img="<?php echo htmlspecialchars($c['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                aria-label="عرض <?php echo htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8'); ?> بحجم كامل">
                            <span class="img-ph cert-img ph-img" data-label="صورة الشهادة" role="img" aria-label="<?php echo htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8'); ?>" style="background-image: url('<?php echo htmlspecialchars($c['image'], ENT_QUOTES, 'UTF-8'); ?>'), linear-gradient(135deg, #1B4B7A, #0B2545);"></span>
                            <span class="cert-overlay">
                                <span class="cert-title"><?php echo htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="cert-desc"><?php echo htmlspecialchars($c['desc'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="cert-zoom" aria-hidden="true">⤢ عرض</span>
                            </span>
                        </button>
                        <figcaption><?php echo htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8'); ?></figcaption>
                    </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 3) رؤيتنا / رسالتنا -->
    <section class="section-pad bp-hatch-light">
        <div class="container">
            <div class="vm-grid">
                <div class="vm-card" data-reveal="fade-up">
                    <h2>رؤيتنا</h2>
                    <p><?php echo htmlspecialchars(C('about.vision'), ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <div class="vm-card" data-reveal="fade-up">
                    <h2>رسالتنا</h2>
                    <p><?php echo htmlspecialchars(C('about.mission'), ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4) قيمنا -->
    <section class="section-pad">
        <div class="container">
            <div class="section-head text-center">
                <span class="eyebrow">قيمنا</span>
                <h2>المبادئ التي نعمل وفقها</h2>
            </div>
            <div class="features-grid">
                <?php foreach ($values as $v): ?>
                <div class="feature-card" data-reveal="fade-up">
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
                    </span>
                    <h3><?php echo htmlspecialchars($v['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo htmlspecialchars($v['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 5) إحصائيات الشركة -->
    <section class="section-pad">
        <div class="container">
            <div class="section-head text-center">
                <span class="eyebrow">بالأرقام</span>
                <h2>إنجازاتنا في لمحة</h2>
            </div>
            <div class="stats-grid">
                <?php foreach ($stats as $s): ?>
                <div class="stat-card" data-reveal="fade-up">
                    <span class="stat-number" data-count="<?php echo htmlspecialchars($s['value'], ENT_QUOTES, 'UTF-8'); ?>">0</span>
                    <span class="stat-label"><?php echo htmlspecialchars($s['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
