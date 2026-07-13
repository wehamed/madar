<?php
/**
 * footer.php — فوتر قابل لإعادة الاستخدام
 * يُضاف في نهاية كل صفحة بعد المحتوى الرئيسي (</main>).
 */
$year = date('Y');
$social = C('site.social', []);
?>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <h3 class="footer-title"><?php echo htmlspecialchars(C('site.brand'), ENT_QUOTES, 'UTF-8'); ?><?php echo htmlspecialchars(C('site.brand_sub'), ENT_QUOTES, 'UTF-8'); ?></h3>
                <p class="footer-text"><?php echo htmlspecialchars(C('site.footer_text'), ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div class="footer-col">
                <h3 class="footer-title">روابط سريعة</h3>
                <ul class="footer-links">
                    <li><a href="index.php">الرئيسية</a></li>
                    <li><a href="about.php">عن الشركة</a></li>
                    <li><a href="projects.php">مشاريعنا</a></li>
                    <li><a href="branches.php">فروعنا</a></li>
                    <li><a href="contact.php">اتصل بنا</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3 class="footer-title">تواصل معنا</h3>
                <ul class="footer-contact">
                    <li><span aria-hidden="true">📞</span> <a href="<?php echo htmlspecialchars(C('site.phone_href', 'tel:+966000000000'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(C('site.phone'), ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <li><span aria-hidden="true">✉️</span> <a href="mailto:<?php echo htmlspecialchars(C('site.email'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(C('site.email'), ENT_QUOTES, 'UTF-8'); ?></a></li>
                </ul>
                <div class="social">
                    <a class="social-link" href="<?php echo htmlspecialchars($social['twitter'] ?? '#', ENT_QUOTES, 'UTF-8'); ?>" aria-label="تويتر X">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2H21.5l-7.5 8.57L22.5 22h-6.9l-5.4-7.06L3.96 22H.7l8.02-9.17L1.5 2h7.07l4.88 6.45L18.244 2Zm-1.21 18h1.91L7.05 4H5.02l12.014 16Z"/></svg>
                    </a>
                    <a class="social-link" href="<?php echo htmlspecialchars($social['instagram'] ?? '#', ENT_QUOTES, 'UTF-8'); ?>" aria-label="إنستغرام">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96.9-1.38.42.42.82.68 1.38.9.42.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41a3.7 3.7 0 0 1-1.38-.9 3.7 3.7 0 0 1-.9-1.38c-.16-.42-.36-1.06-.41-2.23C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42.42.82.68 1.38.9.42.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s3.5-.01 4.74-.07c1.14-.05 1.76-.24 2.17-.4.55.21.94.47 1.35.88.41.41.67.8.88 1.35.16.41.35 1.03.4 2.17.06 1.24.07 1.59.07 4.74s.01 3.5.07 4.74c.05 1.14.24 1.76.4 2.17.21.55.47.94.88 1.35.41.41.8.67 1.35.88.41.16 1.03.35 2.17.4 1.24.06 1.59.07 4.74.07s3.5-.01 4.74-.07c1.14-.05 1.76-.24 2.17-.4.55-.21.94-.47 1.35-.88.41-.41.67-.8.88-1.35.16-.41.35-1.03.4-2.17.06-1.24.07-1.59.07-4.74s-.01-3.5-.07-4.74c-.05-1.14-.24-1.76-.4-2.17a3.6 3.6 0 0 0-.88-1.35 3.6 3.6 0 0 0-1.35-.88c-.41-.16-1.03-.35-2.17-.4-1.24-.06-1.59-.07-4.74-.07Zm0 3.06a4.98 4.98 0 1 1 0 9.96 4.98 4.98 0 0 1 0-9.96Zm0 8.21a3.23 3.23 0 1 0 0-6.46 3.23 3.23 0 0 0 0 6.46Zm6.34-8.41a1.16 1.16 0 1 1-2.32 0 1.16 1.16 0 0 1 2.32 0Z"/></svg>
                    </a>
                    <a class="social-link" href="<?php echo htmlspecialchars($social['linkedin'] ?? '#', ENT_QUOTES, 'UTF-8'); ?>" aria-label="لينكد إن">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.35V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.07 2.07 0 1 1 0-4.14 2.07 2.07 0 0 1 0 4.14ZM7.12 20.45H3.56V9h3.56v11.45ZM22.22 0H1.77C.8 0 0 .78 0 1.74v20.52C0 23.22.8 24 1.77 24h20.45c.98 0 1.78-.78 1.78-1.74V1.74C24 .78 23.2 0 22.22 0Z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <p><?php echo htmlspecialchars(C('site.copyright'), ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>
    </footer>

    <!-- =========================================================
         Lightbox العام (يُستخدم لعرض شهادات about.php بالحجم الكامل)
         ========================================================= -->
    <div class="lightbox" id="siteLightbox" inert>
        <div class="lightbox-backdrop" data-close-lightbox></div>
        <div class="lightbox-dialog" role="dialog" aria-modal="true" aria-label="عارض الصور">
            <button type="button" class="lightbox-close" data-close-lightbox aria-label="إغلاق">×</button>
            <button type="button" class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="السابق">‹</button>
            <figure class="lightbox-figure">
                <div class="lightbox-media" id="lightboxMedia"></div>
                <figcaption class="lightbox-caption" id="lightboxCaption"></figcaption>
            </figure>
            <button type="button" class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="التالي">›</button>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
