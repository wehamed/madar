<?php
/**
 * projects.php — صفحة مشاريعنا
 */
$page_title = 'مشاريعنا';
$page_description = 'معرض مشاريع شركة الاتحاد للمقاولات والإنشاءات: مبانٍ حكومية، مشاريع بنية تحتية، وأعمال صيانة في مدن المملكة.';
$current_page = 'projects';
include 'includes/header.php';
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
                <article class="project-card tilt" data-category="government" data-reveal="fade-up">
                    <a class="project-media" href="projects.php" aria-label="تفاصيل مجمع الوزارة الإداري">
                        <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة مجمع الوزارة الإداري"></span>
                        <span class="project-overlay">
                            <span class="project-loc">📍 الرياض، المملكة العربية السعودية</span>
                            <span class="eyebrow">مباني حكومية</span>
                            <h3>مجمع الوزارة الإداري</h3>
                            <span class="btn btn-ghost project-cta">التفاصيل</span>
                        </span>
                    </a>
                </article>

                <article class="project-card tilt" data-category="government" data-reveal="fade-up">
                    <a class="project-media" href="projects.php" aria-label="تفاصيل مدرسة الملك سلمان">
                        <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة مدرسة الملك سلمان"></span>
                        <span class="project-overlay">
                            <span class="project-loc">📍 جدة، المملكة العربية السعودية</span>
                            <span class="eyebrow">مباني حكومية</span>
                            <h3>مدرسة الملك سلمان</h3>
                            <span class="btn btn-ghost project-cta">التفاصيل</span>
                        </span>
                    </a>
                </article>

                <article class="project-card tilt" data-category="government" data-reveal="fade-up">
                    <a class="project-media" href="projects.php" aria-label="تفاصيل مستشفى المدينة التخصصي">
                        <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة مستشفى المدينة التخصصي"></span>
                        <span class="project-overlay">
                            <span class="project-loc">📍 الدمام، المملكة العربية السعودية</span>
                            <span class="eyebrow">مباني حكومية</span>
                            <h3>مستشفى المدينة التخصصي</h3>
                            <span class="btn btn-ghost project-cta">التفاصيل</span>
                        </span>
                    </a>
                </article>

                <article class="project-card tilt" data-category="infrastructure" data-reveal="fade-up">
                    <a class="project-media" href="projects.php" aria-label="تفاصيل طريق الميناء السريع">
                        <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة طريق الميناء السريع"></span>
                        <span class="project-overlay">
                            <span class="project-loc">📍 الدمام، المملكة العربية السعودية</span>
                            <span class="eyebrow">بنية تحتية</span>
                            <h3>طريق الميناء السريع</h3>
                            <span class="btn btn-ghost project-cta">التفاصيل</span>
                        </span>
                    </a>
                </article>

                <article class="project-card tilt" data-category="infrastructure" data-reveal="fade-up">
                    <a class="project-media" href="projects.php" aria-label="تفاصيل محطة معالجة المياه">
                        <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة محطة معالجة المياه"></span>
                        <span class="project-overlay">
                            <span class="project-loc">📍 أبها، المملكة العربية السعودية</span>
                            <span class="eyebrow">بنية تحتية</span>
                            <h3>محطة معالجة المياه</h3>
                            <span class="btn btn-ghost project-cta">التفاصيل</span>
                        </span>
                    </a>
                </article>

                <article class="project-card tilt" data-category="infrastructure" data-reveal="fade-up">
                    <a class="project-media" href="projects.php" aria-label="تفاصيل شبكة الصرف الصحي">
                        <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة شبكة الصرف الصحي"></span>
                        <span class="project-overlay">
                            <span class="project-loc">📍 جازان، المملكة العربية السعودية</span>
                            <span class="eyebrow">بنية تحتية</span>
                            <h3>شبكة الصرف الصحي</h3>
                            <span class="btn btn-ghost project-cta">التفاصيل</span>
                        </span>
                    </a>
                </article>

                <article class="project-card tilt" data-category="maintenance" data-reveal="fade-up">
                    <a class="project-media" href="projects.php" aria-label="تفاصيل صيانة مبنى إداري">
                        <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة صيانة مبنى إداري"></span>
                        <span class="project-overlay">
                            <span class="project-loc">📍 نجران، المملكة العربية السعودية</span>
                            <span class="eyebrow">صيانة</span>
                            <h3>صيانة مبنى إداري</h3>
                            <span class="btn btn-ghost project-cta">التفاصيل</span>
                        </span>
                    </a>
                </article>

                <article class="project-card tilt" data-category="maintenance" data-reveal="fade-up">
                    <a class="project-media" href="projects.php" aria-label="تفاصيل عقد صيانة المرافق">
                        <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة عقد صيانة المرافق"></span>
                        <span class="project-overlay">
                            <span class="project-loc">📍 الرياض، المملكة العربية السعودية</span>
                            <span class="eyebrow">صيانة</span>
                            <h3>عقد صيانة المرافق</h3>
                            <span class="btn btn-ghost project-cta">التفاصيل</span>
                        </span>
                    </a>
                </article>

                <article class="project-card tilt" data-category="maintenance" data-reveal="fade-up">
                    <a class="project-media" href="projects.php" aria-label="تفاصيل صيانة مجمع سكني">
                        <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة صيانة مجمع سكني"></span>
                        <span class="project-overlay">
                            <span class="project-loc">📍 جدة، المملكة العربية السعودية</span>
                            <span class="eyebrow">صيانة</span>
                            <h3>صيانة مجمع سكني</h3>
                            <span class="btn btn-ghost project-cta">التفاصيل</span>
                        </span>
                    </a>
                </article>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
