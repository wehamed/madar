<?php
/**
 * admin.php — لوحة تحكم خارجية لتحرير محتوى الموقع (نصوص + صور) دون لمس الكود.
 * الوصول عبر الرابط المباشر فقط: admin.php (لا توجد أي روابط/أزرار لها داخل الموقع العام).
 */
session_start();
require_once __DIR__ . '/includes/content.php';

// إعدادات الدخول (خاصة، غير مُرسَلة للمستودع)
$admin_cfg = __DIR__ . '/data/admin.php';
if (!is_file($admin_cfg)) {
    file_put_contents($admin_cfg, "<?php\nif (!defined('ADMIN_HASH')) {\n    define('ADMIN_HASH', password_hash('admin123', PASSWORD_DEFAULT));\n}\n");
}
require_once $admin_cfg;

// CSRF
if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}
function admin_csrf_ok() {
    return isset($_POST['csrf_token']) && hash_equals($_SESSION['admin_csrf'], $_POST['csrf_token']);
}

// تسجيل الخروج
if (isset($_GET['logout'])) {
    unset($_SESSION['admin']);
    header('Location: admin.php');
    exit;
}

// معالجة تسجيل الدخول
$login_error = '';
if (isset($_POST['login'])) {
    if (!admin_csrf_ok()) {
        $login_error = 'رمز الجلسة غير صالح.';
    } elseif (isset($_POST['password']) && password_verify($_POST['password'], ADMIN_HASH)) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
    } else {
        $login_error = 'كلمة المرور غير صحيحة.';
    }
}

$authed = !empty($_SESSION['admin']);

// معالجة حفظ المحتوى
$saved = isset($_GET['saved']);
$upload_errors = [];
function admin_parse_size($s) {
    $s = trim((string)$s);
    if ($s === '') return 0;
    $u = strtolower($s[strlen($s) - 1]);
    $n = (int)$s;
    switch ($u) {
        case 'g': $n *= 1024;
        case 'm': $n *= 1024;
        case 'k': $n *= 1024;
    }
    return $n;
}
if ($authed && isset($_POST['save_content'])) {
    $cl = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
    $pmax = admin_parse_size(ini_get('post_max_size'));
    if ($cl > 0 && $pmax > 0 && $cl > $pmax) {
        // تجاوز حد الرفع الكلي: بيانات POST مبتورة، لا نعالج ولا نكتب
        $upload_errors[] = 'تجاوزت البيانات المرسلة الحد الأقصى للرفع في الخادم. الرجاء رفع صور أصغر حجمًا أو تقليل عددها.';
        $saved = false;
    } elseif (!admin_csrf_ok()) {
        $saved = false;
    } else {
        $content = load_content();
        admin_apply_save($content, '');
        save_content($content);

        // تغيير كلمة المرور إن وُجدت
        if (!empty($_POST['new_password'])) {
            $hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            file_put_contents($admin_cfg, "<?php\nif (!defined('ADMIN_HASH')) {\n    define('ADMIN_HASH', " . var_export($hash, true) . ");\n}\n");
        }
        if (!empty($upload_errors)) {
            $saved = false;
        } else {
            header('Location: admin.php?saved=1');
            exit;
        }
    }
}

/* ============================================================
   دوال العرض والتحرير
   ============================================================ */
function admin_label($path) {
    static $map = [
        'site' => 'بيانات الموقع العامة', 'site.logo' => 'شعار الموقع (اللوجو)', 'site.favicon' => 'أيقونة الموقع (favicon)', 'home' => 'الصفحة الرئيسية', 'about' => 'صفحة من نحن',
        'projects' => 'صفحة المشاريع', 'branches' => 'صفحة الفروع', 'contact' => 'صفحة التواصل',
        'site.social' => 'روابط التواصل الاجتماعي', 'home.hero_slides' => 'صور الـ Hero',
        'home.partners' => 'شعارات الشركاء', 'home.clients' => 'شعارات العملاء',
        'about.values' => 'القيم', 'about.stats' => 'الإحصائيات', 'about.certs' => 'الشهادات والاعتمادات',
        'projects.items' => 'عناصر المشاريع', 'branches.items' => 'عناصر الفروع',
    ];
    if (isset($map[$path])) return $map[$path];
    $k = preg_replace('/^.*\.(\w+)$/', '$1', $path);
    $h = [
        'brand' => 'اسم البرند', 'brand_sub' => 'وصف البرند', 'phone' => 'رقم الهاتف', 'phone_href' => 'رابط الهاتف',
        'email' => 'البريد الإلكتروني', 'address' => 'العنوان', 'hours' => 'ساعات العمل', 'map_embed' => 'رابط الخريطة (embed)',
        'footer_text' => 'نص الفوتر', 'copyright' => 'حقوق النشر', 'hero_title' => 'عنوان الـ Hero', 'hero_sub' => 'وصف الـ Hero',
        'hero_cta' => 'نص زر الـ Hero', 'hero_cta_link' => 'رابط زر الـ Hero', 'about_story' => 'قصة الشركة',
        'vision' => 'الرؤية', 'mission' => 'الرسالة', 'video_poster' => 'صورة غلاف الفيديو',
        'story_p1' => 'الفقرة الأولى', 'story_p2' => 'الفقرة الثانية', 'story_p3' => 'الفقرة الثالثة',
        'items' => 'العناصر', 'title' => 'العنوان', 'text' => 'النص', 'location' => 'الموقع', 'category' => 'التصنيف',
        'city' => 'المدينة', 'badge' => 'شارة', 'image' => 'الصورة', 'desc' => 'الوصف', 'value' => 'القيمة',
        'label' => 'الوصف', 'map_link' => 'رابط الخريطة', 'twitter' => 'تويتر X', 'instagram' => 'إنستغرام', 'linkedin' => 'لينكد إن',
    ];
    return $h[$k] ?? $k;
}
function admin_item_label($parentKey, $i) {
    $m = ['hero_slides' => 'شريحة', 'items' => 'عنصر', 'values' => 'قيمة', 'stats' => 'إحصائية', 'certs' => 'شهادة', 'partners' => 'شعار', 'clients' => 'عميل'];
    return ($m[$parentKey] ?? 'عنصر') . ' ' . ($i + 1);
}
function admin_render($data, $path = '') {
    if (!is_array($data)) return;
    $keys = array_keys($data);
    $numeric = $keys === range(0, count($data) - 1);
    if ($numeric && $data) {
        $allObj = array_reduce($data, function ($c, $x) { return $c && is_array($x); }, true);
        if ($allObj) {
            foreach ($data as $i => $item) {
                echo '<fieldset class="ed-group"><legend>' . admin_item_label(preg_replace('/^.*\.(\w+)$/', '$1', $path), $i) . '</legend>';
                admin_render($item, $path . '.' . $i);
                echo '</fieldset>';
            }
            return;
        }
        $allStr = array_reduce($data, function ($c, $x) { return $c && is_string($x); }, true);
        if ($allStr) {
            echo '<fieldset class="ed-group"><legend>' . admin_label($path) . '</legend>';
            foreach ($data as $i => $val) {
                admin_field_text($path . '.' . $i, $val, 'العنصر ' . ($i + 1));
            }
            echo '</fieldset>';
            return;
        }
    }
    foreach ($data as $k => $v) {
        $p = $path === '' ? $k : $path . '.' . $k;
        if (is_array($v)) {
            echo '<fieldset class="ed-group"><legend>' . admin_label($p) . '</legend>';
            admin_render($v, $p);
            echo '</fieldset>';
        } else {
            admin_field_leaf($p, $v);
        }
    }
}
function admin_field_leaf($path, $value) {
    $label = admin_label($path);
    if (is_image_leaf($path, $value)) {
        echo '<div class="ed-field ed-img"><label>' . $label . '</label>';
        if ($value && file_exists(__DIR__ . '/' . $value)) {
            echo '<img class="ed-preview" src="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '" alt="">';
        }
        echo '<input type="file" name="f[' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . ']" accept="image/*">';
        echo '<input type="hidden" name="k[' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . ']" value="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '">';
        if ($value) {
            echo '<label class="ed-remove"><input type="checkbox" name="r[' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . ']"> إزالة الصورة</label>';
        }
        echo '</div>';
        return;
    }
    $long = mb_strlen($value) > 70 || strpos($value, "\n") !== false;
    if ($long) {
        echo '<div class="ed-field"><label>' . $label . '</label><textarea name="t[' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . ']" rows="4">' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '</textarea></div>';
    } else {
        echo '<div class="ed-field"><label>' . $label . '</label><input type="text" name="t[' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . ']" value="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"></div>';
    }
}
function admin_field_text($path, $value, $label) {
    echo '<div class="ed-field"><label>' . $label . '</label><input type="text" name="t[' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . ']" value="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"></div>';
}

// معالجة الحفظ الفعلي (تطبيق POST/FILES على بنية المحتوى)
function admin_apply_save(&$node, $path) {
    if (is_array($node)) {
        foreach ($node as $k => &$v) {
            $p = $path === '' ? $k : $path . '.' . $k;
            admin_apply_save($v, $p);
        }
        return;
    }
    if (is_image_leaf($path, $node)) {
        if (isset($_POST['r'][$path])) { $node = ''; return; }
        $new = admin_save_upload($_FILES['f'] ?? [], $path);
        if ($new !== null) { $node = $new; return; }
        $node = $_POST['k'][$path] ?? $node;
        return;
    }
    if (isset($_POST['t'][$path])) {
        $node = $_POST['t'][$path];
    }
}
function admin_save_upload($files, $p) {
    global $upload_errors;
    $name = $files['name'][$p] ?? '';
    $tmp  = $files['tmp_name'][$p] ?? '';
    $err  = $files['error'][$p] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_NO_FILE) return null;
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
        $upload_errors[] = 'الصورة «' . htmlspecialchars(basename($name), ENT_QUOTES, 'UTF-8') . '» تتجاوز الحد الأقصى للرفع في الخادم.';
        return null;
    }
    if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) return null;
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp);
    $extMap = [
        'image/png' => 'png', 'image/jpeg' => 'jpg', 'image/jpg' => 'jpg',
        'image/webp' => 'webp', 'image/gif' => 'gif', 'image/svg+xml' => 'svg',
    ];
    $ext = $extMap[$mime] ?? false;
    if ($ext === false) {
        $upload_errors[] = 'صيغة الصورة «' . htmlspecialchars(basename($name), ENT_QUOTES, 'UTF-8') . '» غير مدعومة (استخدم PNG / JPG / WEBP / GIF / SVG).';
        return null;
    }
    $maxBytes = 8 * 1024 * 1024;
    if (filesize($tmp) > $maxBytes) {
        $upload_errors[] = 'الصورة «' . htmlspecialchars(basename($name), ENT_QUOTES, 'UTF-8') . '» حجمها كبير جدًا (الحد الأقصى 8 ميجابايت).';
        return null;
    }
    // تحسين الصورة (ضغط + تصغير الأبعاد + تحويل WebP) إن توفّر GD
    $optimized = ($ext !== 'svg') ? admin_optimize_image($tmp, $mime) : null;
    $outExt = $optimized ? 'webp' : $ext;
    $srcPath = $optimized ?: $tmp;
    $dir = __DIR__ . '/uploads/content';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $base = 'content_' . preg_replace('/[^a-z0-9]/i', '_', $p) . '_' . time();
    $filename = $base . '.' . $outExt;
    while (file_exists($dir . '/' . $filename)) {
        $filename = $base . '_' . bin2hex(random_bytes(2)) . '.' . $outExt;
    }
    $dest = $dir . '/' . $filename;
    if ($optimized) {
        $ok = @rename($srcPath, $dest) || (is_file($srcPath) && copy($srcPath, $dest));
        @unlink($srcPath);
    } else {
        $ok = move_uploaded_file($tmp, $dest);
    }
    return $ok ? ('uploads/content/' . $filename) : null;
}

/** يضغط الصورة ويحوّلها لـ WebP (يعمل فقط إن توفّر GD في الخادم). يُعيد مسار ملف مؤقت أو false. */
function admin_optimize_image($tmp, $mime) {
    if (!function_exists('imagewebp')) return false;
    switch ($mime) {
        case 'image/png':  $src = @imagecreatefrompng($tmp); break;
        case 'image/jpeg': case 'image/jpg': $src = @imagecreatefromjpeg($tmp); break;
        case 'image/webp': $src = @imagecreatefromwebp($tmp); break;
        case 'image/gif':  $src = @imagecreatefromgif($tmp); break;
        default: return false;
    }
    if (!$src) return false;
    $w = imagesx($src); $h = imagesy($src);
    $max = 1600;
    $scale = min(1, $max / max($w, $h));
    $nw = max(1, (int)round($w * $scale));
    $nh = max(1, (int)round($h * $scale));
    $dst = imagecreatetruecolor($nw, $nh);
    if ($mime === 'image/png' || $mime === 'image/webp') {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $trans = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefill($dst, 0, 0, $trans);
    }
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    $out = tempnam(sys_get_temp_dir(), 'opt');
    $ok = imagewebp($dst, $out, 82);
    imagedestroy($src); imagedestroy($dst);
    if (!$ok || !is_file($out) || filesize($out) < 1) { @unlink($out); return false; }
    return $out;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>لوحة تحكم الموقع</title>
    <style>
        :root { --navy:#0B2545; --steel:#1B4B7A; --amber:#E8A33D; }
        * { box-sizing: border-box; }
        body { margin:0; font-family:'Tajawal',system-ui,sans-serif; background:#f1f4f8; color:#1a2330; }
        header.ed-top { background:var(--navy); color:#fff; padding:14px 22px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; }
        header.ed-top h1 { font-size:18px; margin:0; }
        .ed-wrap { max-width:980px; margin:24px auto; padding:0 16px; }
        .ed-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:18px; margin-bottom:18px; }
        .ed-group { border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; margin:0 0 14px; }
        .ed-group > legend { font-weight:700; color:var(--steel); padding:0 8px; }
        .ed-field { margin-bottom:12px; }
        .ed-field > label { display:block; font-size:13px; font-weight:600; margin-bottom:5px; color:#334155; }
        .ed-field input[type=text], .ed-field textarea { width:100%; padding:9px 11px; border:1px solid #cbd5e1; border-radius:8px; font:inherit; }
        .ed-field textarea { resize:vertical; }
        .ed-img .ed-preview { display:block; max-width:220px; max-height:140px; border-radius:8px; margin:6px 0; border:1px solid #e2e8f0; }
        .ed-remove { font-size:13px; display:inline-flex; gap:6px; align-items:center; margin-top:4px; }
        .btn { display:inline-block; padding:10px 18px; border:0; border-radius:8px; font:inherit; font-weight:700; cursor:pointer; text-decoration:none; }
        .btn-primary { background:var(--amber); color:#1a2330; }
        .btn-ghost { background:#e2e8f0; color:#1a2330; }
        .alert { padding:10px 14px; border-radius:8px; margin-bottom:14px; }
        .alert-success { background:#dcfce7; color:#166534; }
        .alert-error { background:#fee2e2; color:#991b1b; }
        .login-box { max-width:380px; margin:80px auto; }
        .login-box input[type=password] { width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; font:inherit; margin-bottom:12px; }
        a.ed-link { color:#fff; background:rgba(255,255,255,.15); padding:7px 12px; border-radius:8px; text-decoration:none; font-size:13px; }
        .hint { font-size:12px; color:#64748b; margin-top:6px; }
    </style>
</head>
<body>
<?php if (!$authed): ?>
    <div class="ed-wrap login-box ed-card">
        <h1 style="margin-bottom:14px;">دخول لوحة التحكم</h1>
        <?php if ($login_error): ?><div class="alert alert-error"><?php echo $login_error; ?></div><?php endif; ?>
        <form method="POST" action="admin.php">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['admin_csrf']; ?>">
            <label class="ed-field"><span style="font-weight:600;">كلمة المرور</span>
                <input type="password" name="password" required autofocus>
            </label>
            <button type="submit" name="login" class="btn btn-primary" style="width:100%;">دخول</button>
        </form>
        <p class="hint">كلمة المرور الافتراضية: <code>admin123</code> — غيّرها من داخل اللوحة.</p>
    </div>
<?php else: ?>
    <header class="ed-top">
        <h1>لوحة تحكم الموقع — الاتحاد للمقاولات</h1>
        <a class="ed-link" href="admin.php?logout=1">تسجيل الخروج</a>
    </header>
    <div class="ed-wrap">
        <?php if ($upload_errors): ?><div class="alert alert-error"><?php echo implode('<br>', array_map(function ($e) { return htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); }, $upload_errors)); ?></div><?php endif; ?>
        <?php if ($saved): ?><div class="alert alert-success">✅ تم حفظ التغييرات بنجاح.</div><?php endif; ?>
        <form method="POST" action="admin.php" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['admin_csrf']; ?>">
            <div class="ed-card">
                <h2 style="margin-top:0;">محتوى الموقع</h2>
                <p class="hint">عدّل النصوص والصور من هنا؛ كل التغييرات تُحفظ فورًا دون الحاجة للمس الكود أو التنسيق.</p>
                <?php admin_render(load_content()); ?>
            </div>
            <div class="ed-card">
                <h2 style="margin-top:0;">الأمان</h2>
                <div class="ed-field">
                    <label>تغيير كلمة المرور (اتركها فارغة للإبقاء)</label>
                    <input type="text" name="new_password" autocomplete="new-password" placeholder="كلمة مرور جديدة">
                </div>
            </div>
            <button type="submit" name="save_content" class="btn btn-primary">حفظ كل التغييرات</button>
            <a class="btn btn-ghost" href="index.php" style="margin-inline-start:8px;">عرض الموقع ↗</a>
        </form>
    </div>
<?php endif; ?>
</body>
</html>
