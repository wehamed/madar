<?php
/**
 * contact.php — صفحة اتصل بنا (فورم تواصل فعلي)
 */
$page_title = 'اتصل بنا';
$page_description = 'تواصل مع شركة الاتحاد للمقاولات والإنشاءات عبر نموذج الرسالة، أو عبر الهاتف والبريد الإلكتروني وعناوين الفروع.';
session_start();
$current_page = 'contact';

// حالة الإرسال (من الـ redirect بعد المعالجة)
$status = isset($_GET['status']) ? $_GET['status'] : '';
$msg    = isset($_GET['msg']) ? htmlspecialchars(urldecode($_GET['msg']), ENT_QUOTES, 'UTF-8') : '';

// استرجاع القيم القديمة بعد خطأ (وامسحها بعد العرض)
$old = isset($_SESSION['form_old']) ? $_SESSION['form_old'] : [];
unset($_SESSION['form_old']);

// توليد CSRF token إن لم يوجد
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$form_return_page = 'contact.php';

include 'includes/header.php';
?>
<main>
    <!-- 1) Page Header + Breadcrumb -->
    <section class="page-header">
        <div class="container">
            <h1>اتصل بنا</h1>
            <nav aria-label="مسار التنقل">
                <ol class="breadcrumb">
                    <li><a href="index.php">الرئيسية</a></li>
                    <li aria-current="page">اتصل بنا</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- 2) قسم التوظيف -->
    <section class="section-pad employment-section">
        <div class="container">
            <div class="section-head text-center">
                <span class="eyebrow">انضم إلى فريقنا</span>
                <h2><?php echo htmlspecialchars(C('contact.employment_title'), ENT_QUOTES, 'UTF-8'); ?></h2>
            </div>
            <p class="text-center employment-intro"><?php echo htmlspecialchars(C('contact.employment_intro'), ENT_QUOTES, 'UTF-8'); ?></p>
            <div class="text-center">
                <button type="button" class="btn btn-primary" data-open-modal="employmentModal">تقديم طلب توظيف</button>
            </div>
        </div>
    </section>

    <!-- 3) عمودين: فورم + بيانات تواصل وخريطة -->
    <section class="section-pad">
        <div class="container">
            <div class="contact-grid">
                <!-- الفورم (partial مشترك) -->
                <div class="contact-card" data-reveal="fade-up">
                    <?php if ($status === 'success'): ?>
                        <div class="alert alert-success" role="alert">✅ تم إرسال رسالتك بنجاح، سيتواصل معك فريقنا في أقرب وقت.</div>
                    <?php elseif ($status === 'error'): ?>
                        <div class="alert alert-error" role="alert">⚠️ <?php echo $msg; ?></div>
                    <?php endif; ?>

                    <?php include 'includes/contact-form.php'; ?>
                </div>

                <!-- بيانات التواصل + خريطة -->
                <aside class="contact-info" data-reveal="fade-up">
                    <h2>بيانات التواصل</h2>
                    <div class="contact-info-item">
                        <span class="ci-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg></span>
                        <div>
                            <strong>العنوان</strong><br>
                            <?php echo htmlspecialchars(C('site.address'), ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <span class="ci-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.4-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg></span>
                        <div>
                            <strong>الهاتف</strong><br>
                            <a href="<?php echo htmlspecialchars(C('site.phone_href', 'tel:+966000000000'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(C('site.phone'), ENT_QUOTES, 'UTF-8'); ?></a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <span class="ci-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
                        <div>
                            <strong>البريد الإلكتروني</strong><br>
                            <a href="mailto:<?php echo htmlspecialchars(C('site.email'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(C('site.email'), ENT_QUOTES, 'UTF-8'); ?></a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <span class="ci-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                        <div>
                            <strong>ساعات العمل</strong><br>
                            <?php echo htmlspecialchars(C('site.hours'), ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    </div>

                    <div class="contact-mini-map">
                        <iframe
                            src="<?php echo htmlspecialchars(C('site.map_embed'), ENT_QUOTES, 'UTF-8'); ?>"
                            title="موقع شركة الاتحاد للمقاولات والإنشاءات في الرياض"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- Modal التوظيف (يُرسل عبر fetch بصيغة JSON إلى includes/apply-job.php) -->
    <div class="modal" id="employmentModal" inert>
        <div class="modal-backdrop" data-close-modal></div>
        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="employmentModalTitle">
            <button type="button" class="modal-close" data-close-modal aria-label="إغلاق">×</button>
            <div class="modal-head">
                <span class="eyebrow">انضم إلى فريقنا</span>
                <h2 id="employmentModalTitle">طلب توظيف</h2>
                <p>املأ النموذج وأرفق سيرتك الذاتية، وسيتواصل معك فريق الموارد البشرية.</p>
            </div>

            <form id="employmentForm" class="modal-body" method="POST" action="includes/apply-job.php" enctype="multipart/form-data" novalidate>
                <div class="form-group">
                    <label class="form-label" for="applicant_name">الاسم الكامل *</label>
                    <input class="form-control" type="text" id="applicant_name" name="applicant_name" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="applicant_email">البريد الإلكتروني *</label>
                    <input class="form-control" type="email" id="applicant_email" name="applicant_email" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="applicant_phone">رقم الجوال *</label>
                    <input class="form-control" type="tel" id="applicant_phone" name="applicant_phone" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="applicant_position">الوظيفة المتقدم لها *</label>
                    <select class="form-control" id="applicant_position" name="applicant_position" required>
                        <option value="">اختر الوظيفة…</option>
                        <option value="مهندس مدني">مهندس مدني</option>
                        <option value="مهندس معماري">مهندس معماري</option>
                        <option value="فني صيانة">فني صيانة</option>
                        <option value="مشرف موقع">مشرف موقع</option>
                        <option value="محاسب">محاسب</option>
                        <option value="أخرى">أخرى</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="applicant_message">نبذة عنك (اختياري)</label>
                    <textarea class="form-control" id="applicant_message" name="applicant_message" placeholder="اختصار للخبرات والمؤهلات"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="applicant_cv">السيرة الذاتية (PDF/Word، حد أقصى 2MB) *</label>
                    <input class="form-control" type="file" id="applicant_cv" name="applicant_cv" accept=".pdf,.doc,.docx" required>
                    <span class="form-hint">الصيغ المدعومة: PDF, DOC, DOCX</span>
                </div>

                <!-- Honeypot: يخفى عن البشر -->
                <div class="honeypot" inert>
                    <label for="company_url">اترك هذا الحقل فارغًا</label>
                    <input type="text" id="company_url" name="company_url" tabindex="-1" autocomplete="off">
                </div>

                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="form-feedback" id="employmentFeedback" role="alert" hidden></div>
                <button type="submit" class="btn btn-primary btn-block" id="employmentSubmit">إرسال الطلب</button>
            </form>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
