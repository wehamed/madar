<?php
/**
 * test.php — صفحة تجريبية للتأكد بصريًا من الهيدر والفوتر قبل بناء الصفحات.
 * TODO: حذف هذا الملف قبل النشر النهائي.
 */
$current_page = ''; // لا يطابق أي صفحة → لا يوجد رابط نشط
include 'includes/header.php';
?>
<main class="container" style="min-height: 80vh; padding-block: var(--space-8);">
    <section class="bp-hatch section-pad" style="border-radius: var(--radius); padding: var(--space-6);">
        <h1>صفحة تجريبية</h1>
        <p>هذا المحتوى مؤقت لاختبار تصميم الهيدر والفوتر فقط. افتح هذه الصفحة للتأكد من ظهورهما بشكل صحيح.</p>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
