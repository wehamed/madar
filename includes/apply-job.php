<?php
/**
 * apply-job.php — معالجة نموذج التوظيف (Vanilla PHP).
 * يُستدعى عبر fetch بصيغة FormData ويرد بـ JSON:
 *   {"status":"success"|"error","message":"...","errors":[...]}
 *
 * نمط الحماية: CSRF token + Honeypot + رفع ملف آمن إلى uploads/cv/.
 */

header('Content-Type: application/json; charset=utf-8');

// 1) يجب أن يكون الطلب POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'الطريقة غير مسموحة.']);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2) التحقق من CSRF token
if (!isset($_POST['csrf_token'], $_SESSION['csrf_token'])
    || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'انتهت صلاحية الجلسة، يرجى إعادة فتح النموذج.']);
    exit;
}

// 3) Honeypot — أي بوت يملأه يُرفض بهدوء
if (!empty($_POST['company_url'])) {
    echo json_encode(['status' => 'success', 'message' => 'تم استلام طلبك، سنتواصل معك قريبًا.']);
    exit;
}

// 2.5) حدّ بسيط لمنع إغراق المرفقات (rate limit: 10 ثوانٍ)
$now = time();
if (isset($_SESSION['last_cv_submit']) && ($now - (int) $_SESSION['last_cv_submit']) < 10) {
    echo json_encode(['status' => 'error', 'message' => 'الرجاء الانتظار قليلًا قبل إرسال طلب جديد.']);
    exit;
}

// 4) تنظيف المدخلات
$name     = trim(htmlspecialchars($_POST['applicant_name']     ?? '', ENT_QUOTES, 'UTF-8'));
$email    = trim(htmlspecialchars($_POST['applicant_email']    ?? '', ENT_QUOTES, 'UTF-8'));
$phone    = trim(htmlspecialchars($_POST['applicant_phone']    ?? '', ENT_QUOTES, 'UTF-8'));
$position = trim(htmlspecialchars($_POST['applicant_position'] ?? '', ENT_QUOTES, 'UTF-8'));
$message  = trim(htmlspecialchars($_POST['applicant_message']  ?? '', ENT_QUOTES, 'UTF-8'));

$errors = [];
if ($name === '')     $errors[] = 'الرجاء إدخال الاسم الكامل.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'الرجاء إدخال بريد إلكتروني صحيح.';
if ($phone === '')    $errors[] = 'الرجاء إدخال رقم الجوال.';
if ($position === '') $errors[] = 'الرجاء اختيار الوظيفة المتقدم لها.';

// 5) التحقق من الملف المرفق (CV)
$uploadDir = __DIR__ . '/../uploads/cv/';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}
$allowed = ['pdf' => 'application/pdf', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
$maxSize = 2 * 1024 * 1024; // 2MB

if (!isset($_FILES['applicant_cv']) || $_FILES['applicant_cv']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'الرجاء إرفاق ملف السيرة الذاتية.';
} else {
    $file = $_FILES['applicant_cv'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : '';
    finfo_close($finfo);

    if (!array_key_exists($ext, $allowed)) {
        $errors[] = 'صيغة الملف غير مدعومة (استخدم PDF أو Word).';
    } else {
        // بعض بيئات fileinfo تكتشف docx كـ application/zip — نسمح بذلك
        $okMime = ($mime === $allowed[$ext]);
        if (!$okMime && $ext === 'docx' && in_array($mime, ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'], true)) {
            $okMime = true;
        }
        if (!$okMime) {
            $errors[] = 'نوع الملف غير مطابق للمحتوى.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'حجم الملف يتجاوز الحد المسموح (2MB).';
        }
    }
}

if ($errors) {
    echo json_encode(['status' => 'error', 'message' => implode(' ', $errors), 'errors' => $errors]);
    exit;
}

// 6) حفظ الملف باسم آمن
$safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $name) . '_' . time() . '.' . $ext;
$dest = $uploadDir . $safeName;
if (!move_uploaded_file($file['tmp_name'], $dest)) {
    echo json_encode(['status' => 'error', 'message' => 'تعذر حفظ الملف، حاول لاحقًا.']);
    exit;
}

// 7) تسجيل الطلب في ملف CSV بسيط (بدون قاعدة بيانات)
$logFile = $uploadDir . 'applications.csv';
$fp = fopen($logFile, 'a');
if ($fp) {
    if (filesize($logFile) === 0) {
        fputcsv($fp, ['timestamp', 'name', 'email', 'phone', 'position', 'message', 'cv_file']);
    }
    fputcsv($fp, [
        date('Y-m-d H:i:s'),
        $name, $email, $phone, $position, $message, $safeName
    ]);
    fclose($fp);
}

// 8) رد JSON بنجاح
$_SESSION['last_cv_submit'] = time();
echo json_encode([
    'status'  => 'success',
    'message' => 'تم استلام طلبك بنجاح، وسيتواصل معك فريق الموارد البشرية قريبًا.',
]);
exit;
