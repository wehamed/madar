<?php
/**
 * send-mail.php — معالجة فورم التواصل (Vanilla PHP، بدون أي مكتبات خارجية).
 *
 * TODO تحسين مستقبلي: استبدال دالة mail() بـ PHPMailer + إرسال عبر SMTP
 * موثوق (يدعم HTML والمرفقات وتجنّب مجلدات البريد العشوائي Spam).
 *
 * نمط الحماية: CSRF token + Honeypot + Post/Redirect/Get.
 */

session_start();

// 1) يجب أن يكون الطلب POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.php?status=error&msg=' . urlencode('الطلب غير صحيح.'));
    exit;
}

// 2) التحقق من CSRF token
if (!isset($_POST['csrf_token'], $_SESSION['csrf_token'])
    || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    header('Location: ../contact.php?status=error&msg=' . urlencode('انتهت صلاحية الجلسة، يرجى المحاولة مرة أخرى.'));
    exit;
}

// 3) Honeypot — لو اتملأ، نرجع نجاح وهمي بدون إرسال (إرباك البوتات)
if (!empty($_POST['website_url'])) {
    header('Location: ../contact.php?status=success');
    exit;
}

// 4) تنظيف المدخلات (sanitize)
$name    = trim(htmlspecialchars($_POST['name']    ?? '', ENT_QUOTES, 'UTF-8'));
$email   = trim(htmlspecialchars($_POST['email']   ?? '', ENT_QUOTES, 'UTF-8'));
$phone   = trim(htmlspecialchars($_POST['phone']   ?? '', ENT_QUOTES, 'UTF-8'));
$subject = trim(htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES, 'UTF-8'));
$message = trim(htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8'));

// 5) التحقق من الحقول المطلوبة
$errors = [];
if ($name === '') {
    $errors[] = 'الرجاء إدخال الاسم.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'الرجاء إدخال بريد إلكتروني صحيح.';
}
if ($message === '') {
    $errors[] = 'الرجاء إدخال الرسالة.';
}

if ($errors) {
    // احفظ القيم المدخلة لإرجاعها للفورم بعد الريدايركت
    $_SESSION['form_old'] = [
        'name'    => $name,
        'email'   => $email,
        'phone'   => $phone,
        'subject' => $subject,
        'message' => $message,
    ];
    header('Location: ../contact.php?status=error&msg=' . urlencode(implode(' ', $errors)));
    exit;
}

// 6) إرسال البريد عبر دالة mail() القياسية
$to = 'info@example.com'; // TODO: غيّر لإيميل الشركة الحقيقي + تأكد إعداد SMTP/السيرفر
$emailSubject = ($subject !== '') ? $subject : 'رسالة تواصل جديدة من الموقع';

$body = "اسم المرسل: $name\n";
$body .= "البريد الإلكتروني: $email\n";
$body .= "رقم الجوال: " . ($phone !== '' ? $phone : '—') . "\n";
$body .= "الموضوع: " . ($subject !== '' ? $subject : '—') . "\n";
$body .= "----------------------------------------\n";
$body .= "الرسالة:\n$message\n";

// From ثابت (الشركة) + Reply-To للمرسل (أفضل ممارسة، يتجنّب رفض السيرفر)
$headers = "From: $to\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// ترميز العنوان لدعم العربية
$encodedSubject = '=?UTF-8?B?' . base64_encode($emailSubject) . '?=';

$sent = @mail($to, $encodedSubject, $body, $headers);

// صفحة الإرجاع (مسموح بها فقط لتفادي Open Redirect)
$allowedReturn = ['index.php' => true, 'contact.php' => true];
$returnPage = (isset($_POST['redirect_to']) && isset($allowedReturn[$_POST['redirect_to']]))
    ? $_POST['redirect_to']
    : 'contact.php';

if ($sent) {
    header('Location: ../' . $returnPage . '?status=success');
    exit;
}

// فشل الإرسال: نحتفظ بالرسالة في ملف آمن (spool) حتى لا تضيع، ثم نبلغ المستخدم
spoolMessage($name, $email, $phone, $subject, $message);
$_SESSION['form_old'] = [
    'name'    => $name,
    'email'   => $email,
    'phone'   => $phone,
    'subject' => $subject,
    'message' => $message,
];
header('Location: ../' . $returnPage . '?status=error&msg=' . urlencode('تعذر إرسال الرسالة آنيًا (السيرفر غير مهيّأ للبريد)، لكن تم تسجيل رسالتك وسيتواصل معك فريقنا.'));
exit;

/**
 * spoolMessage — يحفظ الرسالة في ملف داخل data/ محمي بـ .htaccess
 * (احتياط عند تعذّر إرسال البريد، حتى لا تضيع الرسائل).
 */
function spoolMessage($name, $email, $phone, $subject, $message) {
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
    $ht = $dir . '/.htaccess';
    if (!is_file($ht)) { @file_put_contents($ht, "Require all denied\nOptions -Indexes\n"); }
    $file = $dir . '/inquiries.log';
    $line = date('Y-m-d H:i:s') . " | $name | $email | $phone | $subject | $message\n";
    @file_put_contents($file, $line, FILE_APPEND);
}
