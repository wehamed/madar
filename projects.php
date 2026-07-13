<?php
/**
 * projects.php — صفحة مشاريعنا
 */
$page_title = 'مشاريعنا';
$page_description = 'معرض مشاريع شركة الاتحاد للمقاولات والإنشاءات: مبانٍ حكومية، مشاريع بنية تحتية، وأعمال صيانة في مدن المملكة.';
$current_page = 'projects';
include 'includes/header.php';

$projects = C('projects.items', []);
?>
<main>
    <!-- 1) Page Header + Breadcrumb -->
    <section class="page-header">
        <div class="container">
            <h1>مشاريعنا</h1>
            <nav aria-label="مسار التنقل">
                <ol class="breadcrumb">
                    <li><a href="index.php">الرئيسية</a></li>
                    <li aria-current="page">مشاريعنا</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- 2) فلتر التصنيف -->
    <section class="section-pad" style="padding-bottom: 0;">
        <div class="container">
            <div class="filter-bar" id="projectFilter" role="group" aria-label="تصفية المشاريع حسب التصنيف" data-reveal="fade-up">
                <button class="filter-btn active" data-filter="all" type="button">الكل</button>
                <button class="filter-btn" data-filter="government" type="button">مباني حكومية</button>
                <button class="filter-btn" data-filter="infrastructure" type="button">بنية تحتية</button>
                <button class="filter-btn" data-filter="maintenance" type="button">صيانة</button>
            </div>
        </div>
    </section>

    <!-- 3) شبكة المشاريع -->
    <section class="section-pad">
        <div class="container">
            <div class="section-head text-center">
                <span class="eyebrow">أعمالنا</span>
                <h2>مشاريعنا المنجزة</h2>
            </div>
            <div class="projects-grid" id="projectsGrid">
                <?php foreach ($projects as $p): ?>
                <article class="project-card tilt" data-category="<?php echo htmlspecialchars($p['category'], ENT_QUOTES, 'UTF-8'); ?>" data-reveal="fade-up">
                    <a class="project-media" href="projects.php" aria-label="تفاصيل <?php echo htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8'); ?>">
                        <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة <?php echo htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8'); ?>" style="background-image: url('<?php echo htmlspecialchars($p['image'], ENT_QUOTES, 'UTF-8'); ?>'), linear-gradient(135deg, #1B4B7A, #0B2545);"></span>
                        <span class="project-overlay">
                            <span class="project-loc"><?php echo htmlspecialchars($p['location'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="eyebrow"><?php
                                $catLabels = ['government' => 'مباني حكومية', 'infrastructure' => 'بنية تحتية', 'maintenance' => 'صيانة'];
                                echo htmlspecialchars($catLabels[$p['category']] ?? $p['category'], ENT_QUOTES, 'UTF-8');
                            ?></span>
                            <h3><?php echo htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <span class="btn btn-ghost project-cta">التفاصيل</span>
                        </span>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
