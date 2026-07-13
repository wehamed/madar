<?php
/**
 * about.php — صفحة معلومات عنا
 */
$page_title = 'معلومات عنا';
$page_description = 'تعرف على شركة الاتحاد للمقاولات والإنشاءات: قصتنا، رؤيتنا، رسالتنا، قيمنا، شهاداتنا واعتماداتنا، وإحصائيات إنجازاتنا.';
$current_page = 'about';
include 'includes/header.php';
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
            <!-- TODO: استبدل بالمحتوى الحقيقي -->
            <p>شركة الاتحاد للمقاولات والإنشاءات هي شركة مقاولات وإنشاءات خليجية متخصصة في المقاولات العامة، وصيانة المباني والمرافق، ومشاريع البنية التحتية. نقدم حلولاً إنشائية متكاملة تجمع بين الكفاءة الهندسية وأفضل ممارسات التنفيذ.</p>
            <!-- TODO: سنة التأسيس افتراضية — استبدلها بالسنة الحقيقية -->
            <p>تأسست الشركة عام <strong>2010م</strong> (سنة تأسيس افتراضية — TODO)، ونمت لتصبح واحدة من الكيانات الموثوقة في تنفيذ المشاريع السكنية والتجارية والصناعية، مدعومة بفريق هندسي وفني ذي خبرة.</p>
            <p>نسعى دائمًا إلى تحقيق قيمة حقيقية لعملائنا من خلال الالتزام بالجودة، السلامة، والاحترافية في كل مشروع ننفذه.</p>

            <!-- شهاداتنا واعتماداتنا (تُفتح في Lightbox) -->
            <div class="cert-block">
                <div class="section-head text-center cert-head">
                    <span class="eyebrow">شهاداتنا واعتماداتنا</span>
                    <h2>شهاداتنا واعتماداتنا</h2>
                </div>
                <div class="cert-grid">
                    <?php
                    $certs = [
                        ['title' => 'شهادة الجودة ISO 9001', 'desc' => 'نظام إدارة الجودة'],
                        ['title' => 'اعتماد السلامة OSHA',   'desc' => 'أنظمة الصحة والسلامة المهنية'],
                        ['title' => 'شهادة البيئة ISO 14001','desc' => 'الإدارة البيئية'],
                        ['title' => 'تقدير التميز 2024',     'desc' => 'جائزة التميز في المقاولات'],
                    ];
                    foreach ($certs as $i => $c):
                    ?>
                    <figure class="cert-card" data-reveal="fade-up">
                        <button type="button" class="cert-trigger" data-lightbox
                                data-lb-title="<?php echo htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-lb-desc="<?php echo htmlspecialchars($c['desc'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-lb-index="<?php echo $i; ?>"
                                data-lb-img="assets/images/cert.svg"
                                aria-label="عرض <?php echo htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8'); ?> بحجم كامل">
                            <span class="img-ph cert-img ph-img" data-label="صورة الشهادة" role="img" aria-label="<?php echo htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8'); ?>" style="background-image: url('assets/images/cert.svg'), linear-gradient(135deg, #1B4B7A, #0B2545);"></span>
                            <span class="cert-overlay">
                                <span class="cert-title"><?php echo $c['title']; ?></span>
                                <span class="cert-desc"><?php echo $c['desc']; ?></span>
                                <span class="cert-zoom" aria-hidden="true">⤢ عرض</span>
                            </span>
                        </button>
                        <figcaption><?php echo $c['title']; ?></figcaption>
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
                    <!-- TODO: استبدل بالرؤية الحقيقية -->
                    <p>أن نكون الخيار الأول والأكثر موثوقية في قطاع المقاولات والإنشاءات بالمنطقة، من خلال جودة تنفيذ تفوق التوقعات وشراكات بناءً على الثقة.</p>
                </div>
                <div class="vm-card" data-reveal="fade-up">
                    <h2>رسالتنا</h2>
                    <!-- TODO: استبدل بالرسالة الحقيقية -->
                    <p>تقديم حلول إنشائية متكاملة بأعلى معايير الجودة والسلامة، مع الالتزام بالمواعيد والشفافية، وإسهام فعّال في تنمية البنية التحتية لوطننا.</p>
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
                <div class="feature-card" data-reveal="fade-up">
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
                    </span>
                    <h3>الجودة</h3>
                    <p>الالتزام بأعلى معايير الجودة في كل تفصيلة من تفاصيل التنفيذ.</p>
                </div>
                <div class="feature-card" data-reveal="fade-up">
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 3l8 4v5c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V7l8-4z"/><path d="M9 12l2 2 4-4"/></svg>
                    </span>
                    <h3>الأمان</h3>
                    <p>بيئة عمل آمنة وحفظ لأرواح العاملين والمنفذين أولوية قصوى.</p>
                </div>
                <div class="feature-card" data-reveal="fade-up">
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 21c5-3 8-6.5 8-11a8 8 0 1 0-16 0c0 4.5 3 8 8 11z"/><path d="M9 12l2 2 4-4"/></svg>
                    </span>
                    <h3>الاستدامة</h3>
                    <p>ممارسات بناء تراعي الكفاءة وتقليل الهدر وحماية البيئة.</p>
                </div>
                <div class="feature-card" data-reveal="fade-up">
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                    <h3>الالتزام</h3>
                    <p>الالتزام التام بالمواعيد والوعود المقدمة لعملائنا وشركائنا.</p>
                </div>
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
                <div class="stat-card" data-reveal="fade-up">
                    <span class="stat-number" data-count="150">0</span>
                    <span class="stat-label">مشروع منجز</span>
                </div>
                <div class="stat-card" data-reveal="fade-up">
                    <span class="stat-number" data-count="15">0</span>
                    <span class="stat-label">سنة خبرة</span>
                </div>
                <div class="stat-card" data-reveal="fade-up">
                    <span class="stat-number" data-count="120">0</span>
                    <span class="stat-label">عميل موثوق</span>
                </div>
                <div class="stat-card" data-reveal="fade-up">
                    <span class="stat-number" data-count="6">0</span>
                    <span class="stat-label">فرع في المملكة</span>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
