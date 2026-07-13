<?php
/**
 * contact-form.php — partial قابل لإعادة الاستخدام لنموذج التواصل.
 * يُستدعى من contact.php و index.php (قسم طرق التواصل).
 * يعتمد على: $old (قيم سابقة بعد خطأ) و $_SESSION['csrf_token']
 * اللذين يجب تعريفهما في الصفحة المستدعية قبل الـ include.
 */
?>
<form method="POST" action="includes/send-mail.php" novalidate>
    <div class="form-group">
        <label class="form-label" for="name">الاسم *</label>
        <input class="form-control" type="text" id="name" name="name" required
               value="<?php echo htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label class="form-label" for="email">البريد الإلكتروني *</label>
        <input class="form-control" type="email" id="email" name="email" required
               value="<?php echo htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label class="form-label" for="phone">رقم الجوال (اختياري)</label>
        <input class="form-control" type="tel" id="phone" name="phone"
               value="<?php echo htmlspecialchars($old['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label class="form-label" for="subject">الموضوع</label>
        <input class="form-control" type="text" id="subject" name="subject"
               value="<?php echo htmlspecialchars($old['subject'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label class="form-label" for="message">الرسالة *</label>
        <textarea class="form-control" id="message" name="message" required><?php echo htmlspecialchars($old['message'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <!-- Honeypot: يخفى عن البشر، أي بوت يملأه فيُرفض -->
    <div class="honeypot" aria-hidden="true" inert>
        <label for="website_url">اترك هذا الحقل فارغًا</label>
        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
    </div>

    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
    <input type="hidden" name="redirect_to" value="<?php echo isset($form_return_page) ? htmlspecialchars($form_return_page, ENT_QUOTES, 'UTF-8') : 'contact.php'; ?>">
    <button type="submit" class="btn btn-primary">إرسال الرسالة</button>
</form>
