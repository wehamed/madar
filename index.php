<?php
/**
 * index.php — الصفحة الرئيسية (الترتيب: Hero سلايدر → من نحن → مشاريع → شركاء → عملاء → تواصل)
 */
// جلسة + CSRF + قيم الفورم (مطلوبة للـ partial المستدعى في قسم التواصل)
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$old = isset($_SESSION['form_old']) ? $_SESSION['form_old'] : [];
unset($_SESSION['form_old']);
$status = isset($_GET['status']) ? $_GET['status'] : '';
$msg    = isset($_GET['msg']) ? htmlspecialchars(urldecode($_GET['msg']), ENT_QUOTES, 'UTF-8') : '';
$form_return_page = 'index.php';

$page_title = 'الرئيسية';
$page_description = 'شركة الاتحاد للمقاولات والإنشاءات — نبني الثقة قبل أن نبني المباني. مقاولات عامة، صيانة مباني، ومشاريع بنية تحتية بأعلى معايير الجودة في المملكة.';
$current_page = 'home';
include 'includes/header.php';
?>
<main>
    <!-- 1) Hero (سلايدر صور قابل للسحب + حركة تلقائية) -->
    <section class="hero" id="hero">
        <div class="hero-slider slider" data-slider data-autoplay="4500" data-perview="1"
             aria-roledescription="carousel" aria-label="صور الرئيسية">
            <div class="slider-track">
                <!-- صور تجريبية (SVG معمارية على هوية الموقع) — استبدلها لاحقًا بصور حقيقية -->
                <div class="hero-slide" style="background-image: url('assets/images/hero-1.svg'), linear-gradient(135deg, #0B2545 0%, #1B4B7A 100%);"></div>
                <div class="hero-slide" style="background-image: url('assets/images/hero-2.svg'), linear-gradient(135deg, #13395E 0%, #3E6585 100%);"></div>
                <div class="hero-slide" style="background-image: url('assets/images/hero-3.svg'), linear-gradient(135deg, #0B2545 0%, #E8A33D 120%);"></div>
            </div>
            <button class="slider-arrow slider-prev" type="button" aria-label="السابق">‹</button>
            <button class="slider-arrow slider-next" type="button" aria-label="التالي">›</button>
        </div>

        <!-- تظليل متدرّج لتحسين تباين النص (فخامة + وضوح) -->
        <div class="hero-shade" aria-hidden="true"></div>

        <!-- طبقة زخرفية معمارية (أقواس إسلامية خليجية) تتحرك بـ parallax خفيف -->
        <svg class="hero-skyline-deco" data-parallax="0.12" viewBox="0 0 1440 320" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
            <path d="M0,320 L0,250 Q40,200 90,160 Q140,200 180,250 Q220,200 270,160 Q320,200 360,250 Q400,200 450,160 Q500,200 540,250 Q580,200 630,160 Q680,200 720,250 Q760,200 810,160 Q860,200 900,250 Q940,200 990,160 Q1040,200 1080,250 Q1120,200 1170,160 Q1220,200 1260,250 Q1300,200 1350,160 Q1400,200 1440,250 L1440,320 Z"
                  fill="rgba(255,255,255,0.05)"/>
        </svg>

        <div class="container hero-content">
            <h1 class="hero-title">نبني الثقة قبل أن نبني المباني</h1>
            <p class="hero-sub">شركة الاتحاد للمقاولات والإنشاءات — شريكك في المقاولات العامة، صيانة المباني والمرافق، ومشاريع البنية التحتية بأعلى معايير الجودة والسلامة.</p>
            <a href="contact.php" class="btn btn-primary">تواصل معنا</a>
        </div>

        <!-- شريط تقدّم الأتمتة (يتزامن مع مدة الـ autoplay) -->
        <span class="hero-progress" aria-hidden="true"></span>

        <!-- القوس المعماري (Skyline/أقواس إسلامية) — العنصر المميز الجديد، م reverse اتجاهه لأعلى داخل الـ Hero -->
        <svg class="hero-curve" data-parallax="0.06" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,120 L0,100 Q40,45 90,15 Q140,45 180,100 Q220,45 270,15 Q320,45 360,100 Q400,45 450,15 Q500,45 540,100 Q580,45 630,15 Q680,45 720,100 Q760,45 810,15 Q860,45 900,100 Q940,45 990,15 Q1040,45 1080,100 Q1120,45 1170,15 Q1220,45 1260,100 Q1300,45 1350,15 Q1400,45 1440,100 L1440,120 Z"></path>
        </svg>
    </section>

    <!-- 2) من نحن: فيديو + فقرة + بطاقتا رؤيتنا/رسالتنا -->
    <section class="section-pad">
        <div class="container about-video-sec">
            <div data-reveal="zoom-in">
                <!-- TODO: استبدل بفيديو تعريفي حقيقي (poster + ملف mp4) -->
                <div class="about-video">
                    <video controls poster="assets/images/video-poster.svg" aria-label="فيديو تعريفي عن شركة الاتحاد">
                        <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
                        <track kind="captions" srclang="ar" label="العربية" src="assets/videos/captions.vtt">
                        متصفحك لا يدعم تشغيل الفيديو.
                    </video>
                </div>
            </div>
            <div>
                <div class="section-head">
                    <span class="eyebrow">من نحن</span>
                    <h2>قصة شركة الاتحاد</h2>
                </div>
                <p data-reveal="fade-up">نحن شركة مقاولات وإنشاءات خليجية نعمل بشغف واحترافية منذ سنوات في تنفيذ المشاريع السكنية والتجارية والصناعية. نجمع بين الخبرة الهندسية والكوادر الوطنية المؤهلة لتقديم حلول إنشائية متكاملة.</p>
                <div class="vm-grid" data-reveal="fade-up">
                    <div class="vm-card">
                        <h2>رؤيتنا</h2>
                        <!-- TODO: استبدل بالرؤية الحقيقية -->
                        <p>أن نكون الخيار الأول والأكثر موثوقية في قطاع المقاولات والإنشاءات بالمنطقة.</p>
                    </div>
                    <div class="vm-card">
                        <h2>رسالتنا</h2>
                        <!-- TODO: استبدل بالرسالة الحقيقية -->
                        <p>تقديم حلول إنشائية متكاملة بأعلى معايير الجودة والسلامة والالتزام بالمواعيد.</p>
                    </div>
                </div>
                <a href="about.php" class="btn btn-ghost" data-reveal="fade-up" style="margin-top: var(--space-2);">اقرأ المزيد</a>
            </div>
        </div>
    </section>

    <!-- 4) مشاريع الشركة (سلايدر أفقي) -->
    <section class="section-pad">
        <div class="container">
            <div class="section-head text-center">
                <span class="eyebrow">أعمالنا</span>
                <h2>مشاريع الشركة</h2>
            </div>
            <div class="slider projects-slider" data-slider data-perview="3" aria-roledescription="carousel" aria-label="مشاريع الشركة">
                <div class="slider-track">
                    <article class="project-card tilt">
                        <a class="project-media" href="projects.php" aria-label="تفاصيل برج الاتحاد السكني">
                            <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة مشروع برج الاتحاد السكني" style="background-image: url('assets/images/b-res.svg'), linear-gradient(135deg, #1B4B7A, #0B2545);"></span>
                            <span class="project-overlay">
                                <span class="project-loc">📍 الرياض</span>
                                <h3>برج الاتحاد السكني</h3>
                                <span class="btn btn-ghost project-cta">التفاصيل</span>
                            </span>
                        </a>
                    </article>
                    <article class="project-card tilt">
                        <a class="project-media" href="projects.php" aria-label="تفاصيل مركز المدينة التجاري">
                            <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة مشروع مركز المدينة التجاري" style="background-image: url('assets/images/b-com.svg'), linear-gradient(135deg, #3E6585, #1B4B7A);"></span>
                            <span class="project-overlay">
                                <span class="project-loc">📍 جدة</span>
                                <h3>مركز المدينة التجاري</h3>
                                <span class="btn btn-ghost project-cta">التفاصيل</span>
                            </span>
                        </a>
                    </article>
                    <article class="project-card tilt">
                        <a class="project-media" href="projects.php" aria-label="تفاصيل طريق الميناء السريع">
                            <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة مشروع طريق الميناء" style="background-image: url('assets/images/b-inf.svg'), linear-gradient(135deg, #1B4B7A, #0B2545);"></span>
                            <span class="project-overlay">
                                <span class="project-loc">📍 الدمام</span>
                                <h3>طريق الميناء السريع</h3>
                                <span class="btn btn-ghost project-cta">التفاصيل</span>
                            </span>
                        </a>
                    </article>
                    <article class="project-card tilt">
                        <a class="project-media" href="projects.php" aria-label="تفاصيل محطة معالجة المياه">
                            <span class="img-ph ph-img" data-label="صورة المشروع" role="img" aria-label="صورة مشروع محطة المعالجة" style="background-image: url('assets/images/b-inf.svg'), linear-gradient(135deg, #3E6585, #0B2545);"></span>
                            <span class="project-overlay">
                                <span class="project-loc">📍 أبها</span>
                                <h3>محطة معالجة المياه</h3>
                                <span class="btn btn-ghost project-cta">التفاصيل</span>
                            </span>
                        </a>
                    </article>
                </div>
                <button class="slider-arrow slider-prev" type="button" aria-label="السابق">‹</button>
                <button class="slider-arrow slider-next" type="button" aria-label="التالي">›</button>
            </div>
            <div class="text-center" style="margin-top: var(--space-4);">
                <a href="projects.php" class="btn btn-primary">كل المشاريع</a>
            </div>
        </div>
    </section>

    <!-- 5) شركاء النجاح (شريط شعارات بسلايدر) -->
    <section class="section-pad">
        <div class="container">
            <div class="section-head text-center">
                <span class="eyebrow">شركاء النجاح</span>
                <h2>شركاؤنا في النجاح</h2>
            </div>
            <div class="slider logo-slider" data-slider data-perview="4" aria-roledescription="carousel" aria-label="شركاء النجاح">
                <div class="slider-track">
                    <div class="logo-item">شركة الأفق</div>
                    <div class="logo-item">مجموعة البناء</div>
                    <div class="logo-item">مصانع الحديد</div>
                    <div class="logo-item">هيئة التطوير</div>
                    <div class="logo-item">شركة الراجحي</div>
                    <div class="logo-item">مؤسسة المدى</div>
                </div>
                <button class="slider-arrow slider-prev" type="button" aria-label="السابق">‹</button>
                <button class="slider-arrow slider-next" type="button" aria-label="التالي">›</button>
            </div>
        </div>
    </section>

    <!-- 6) من عملائنا (تصميم معكوس مختلف) -->
    <section class="section-pad clients-section">
        <div class="container">
            <div class="section-head text-center">
                <span class="eyebrow">من عملائنا</span>
                <h2>ثقة من تعامل معنا</h2>
            </div>
            <div class="slider logo-slider" data-slider data-perview="4" aria-roledescription="carousel" aria-label="من عملائنا">
                <div class="slider-track">
                    <div class="logo-item">أمانة الرياض</div>
                    <div class="logo-item">صحة المنطقة</div>
                    <div class="logo-item">تعليم الشرقية</div>
                    <div class="logo-item">بلدية جدة</div>
                    <div class="logo-item">شركة الكهرباء</div>
                    <div class="logo-item">مجموعة المياه</div>
                </div>
                <button class="slider-arrow slider-prev" type="button" aria-label="السابق">‹</button>
                <button class="slider-arrow slider-next" type="button" aria-label="التالي">›</button>
            </div>
        </div>
    </section>

    <!-- 7) طرق التواصل (نسخة مصغّرة من contact.php) -->
    <section class="section-pad">
        <div class="container">
            <div class="section-head text-center">
                <span class="eyebrow">تواصل معنا</span>
                <h2>طرق التواصل</h2>
            </div>
            <div class="contact-grid">
                <div class="contact-card" data-reveal="fade-up">
                    <?php if ($status === 'success'): ?>
                        <div class="alert alert-success" role="alert">✅ تم إرسال رسالتك بنجاح، سيتواصل معك فريقنا في أقرب وقت.</div>
                    <?php elseif ($status === 'error'): ?>
                        <div class="alert alert-error" role="alert">⚠️ <?php echo $msg; ?></div>
                    <?php endif; ?>
                    <?php include 'includes/contact-form.php'; ?>
                </div>

                <aside class="contact-info" data-reveal="fade-up">
                    <h2>بيانات التواصل</h2>
                    <div class="contact-info-item">
                        <span class="ci-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg></span>
                        <div>
                            <strong>العنوان</strong><br>
                            <!-- TODO: العنوان الحقيقي -->
                            حي العليا، طريق الملك فهد، برج الاتحاد، الرياض.
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <span class="ci-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.4-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg></span>
                        <div>
                            <strong>الهاتف</strong><br>
                            <a href="tel:+966000000000">+966 00 000 0000</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <span class="ci-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
                        <div>
                            <strong>البريد الإلكتروني</strong><br>
                            <a href="mailto:info@example.com">info@example.com</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <span class="ci-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                        <div>
                            <strong>ساعات العمل</strong><br>
                            <!-- TODO: ساعات العمل الحقيقية -->
                            الأحد–الخميس: 8 ص–5 م | الجمعة–السبت: مغلق
                        </div>
                    </div>
                    <div class="contact-mini-map">
                        <iframe
                            src="https://www.openstreetmap.org/export/embed.html?bbox=46.6253%2C24.6736%2C46.7253%2C24.7536&layer=mapnik&marker=24.7136%2C46.6753"
                            title="موقع شركة الاتحاد للمقاولات والإنشاءات في الرياض"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
