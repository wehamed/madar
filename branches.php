<?php
/**
 * branches.php — صفحة فروعنا
 */
$page_title = 'فروعنا';
$page_description = 'فروع شركة الاتحاد للمقاولات والإنشاءات في الرياض، جدة، الدمام، نجران، جازان، وأبها — عناوين وأرقام تواصل وخرائط.';
$current_page = 'branches';
include 'includes/header.php';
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
                <article class="branch-card" data-reveal="fade-up">
                    <span class="branch-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                    </span>
                    <div class="branch-body">
                        <h2 class="branch-city">الرياض <span class="branch-badge">المقر الرئيسي</span></h2>
                        <!-- TODO: استبدل العنوان بالعنوان الحقيقي -->
                        <p class="branch-address">حي العليا، طريق الملك فهد، برج الاتحاد، الدور الثامن، الرياض، المملكة العربية السعودية.</p>
                        <p class="branch-phone">هاتف: <a href="tel:+966112000000">+966 11 200 0000</a></p>
                        <a class="branch-map-link" href="https://www.google.com/maps/search/?api=1&query=24.7136,46.6753" target="_blank" rel="noopener">عرض على الخريطة ↗</a>
                    </div>
                </article>

                <article class="branch-card" data-reveal="fade-up">
                    <span class="branch-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                    </span>
                    <div class="branch-body">
                        <h2 class="branch-city">جدة</h2>
                        <!-- TODO: استبدل العنوان بالعنوان الحقيقي -->
                        <p class="branch-address">حي الشاطئ، طريق الكورنيش الشمالي، مبنى رقم 12، جدة، المملكة العربية السعودية.</p>
                        <p class="branch-phone">هاتف: <a href="tel:+966122000000">+966 12 200 0000</a></p>
                        <a class="branch-map-link" href="https://www.google.com/maps/search/?api=1&query=21.4858,39.1925" target="_blank" rel="noopener">عرض على الخريطة ↗</a>
                    </div>
                </article>

                <article class="branch-card" data-reveal="fade-up">
                    <span class="branch-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                    </span>
                    <div class="branch-body">
                        <h2 class="branch-city">الدمام</h2>
                        <!-- TODO: استبدل العنوان بالعنوان الحقيقي -->
                        <p class="branch-address">حي الشاطئ، طريق الملك سعود، مجمع الاتحاد التجاري، الدمام، المملكة العربية السعودية.</p>
                        <p class="branch-phone">هاتف: <a href="tel:+966132000000">+966 13 200 0000</a></p>
                        <a class="branch-map-link" href="https://www.google.com/maps/search/?api=1&query=26.4207,50.0888" target="_blank" rel="noopener">عرض على الخريطة ↗</a>
                    </div>
                </article>

                <article class="branch-card" data-reveal="fade-up">
                    <span class="branch-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                    </span>
                    <div class="branch-body">
                        <h2 class="branch-city">نجران</h2>
                        <!-- TODO: استبدل العنوان بالعنوان الحقيقي -->
                        <p class="branch-address">حي الفيصلية، طريق الملك عبدالله، مبنى رقم 5، نجران، المملكة العربية السعودية.</p>
                        <p class="branch-phone">هاتف: <a href="tel:+966174000000">+966 17 400 0000</a></p>
                        <a class="branch-map-link" href="https://www.google.com/maps/search/?api=1&query=17.4932,44.1275" target="_blank" rel="noopener">عرض على الخريطة ↗</a>
                    </div>
                </article>

                <article class="branch-card" data-reveal="fade-up">
                    <span class="branch-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                    </span>
                    <div class="branch-body">
                        <h2 class="branch-city">جازان</h2>
                        <!-- TODO: استبدل العنوان بالعنوان الحقيقي -->
                        <p class="branch-address">حي السلام، طريق الأمير نايف، عمارة رقم 9، جازان، المملكة العربية السعودية.</p>
                        <p class="branch-phone">هاتف: <a href="tel:+966173000000">+966 17 300 0000</a></p>
                        <a class="branch-map-link" href="https://www.google.com/maps/search/?api=1&query=16.8892,42.5713" target="_blank" rel="noopener">عرض على الخريطة ↗</a>
                    </div>
                </article>

                <article class="branch-card" data-reveal="fade-up">
                    <span class="branch-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                    </span>
                    <div class="branch-body">
                        <h2 class="branch-city">أبها</h2>
                        <!-- TODO: استبدل العنوان بالعنوان الحقيقي -->
                        <p class="branch-address">حي الموظفين، طريق الملك خالد، مجمع الاتحاد، أبها، المملكة العربية السعودية.</p>
                        <p class="branch-phone">هاتف: <a href="tel:+966172000000">+966 17 200 0000</a></p>
                        <a class="branch-map-link" href="https://www.google.com/maps/search/?api=1&query=18.2163,42.5053" target="_blank" rel="noopener">عرض على الخريطة ↗</a>
                    </div>
                </article>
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
                    src="https://www.openstreetmap.org/export/embed.html?bbox=46.6253%2C24.6736%2C46.7253%2C24.7536&layer=mapnik&marker=24.7136%2C46.6753"
                    title="خريطة موقع الفرع الرئيسي لشركة الاتحاد للمقاولات في الرياض"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
