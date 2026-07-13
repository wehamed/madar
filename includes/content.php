<?php
/**
 * content.php — نظام المحتوى القابل للتحرير (CMS خفيف بلا قاعدة بيانات).
 * يقرأ/writes من data/content.json ويسمح للّوحات الإدارية بتعديل النصوص والصور
 * دون لمس الكود أو الأنماط. يُستدعى تلقائيًا من includes/header.php.
 */

if (!function_exists('load_content')) {
    function content_path() {
        return __DIR__ . '/../data/content.json';
    }

    function load_content() {
        static $cache = null;
        if ($cache !== null) return $cache;
        $file = content_path();
        if (is_file($file)) {
            $dec = json_decode(file_get_contents($file), true);
            $cache = is_array($dec) ? $dec : [];
        } else {
            $cache = [];
        }
        return $cache;
    }

    /**
     * C('site.phone') — يقرأ قيمة من المحتوى عبر مسار مُنقط.
     * يدعم الرمز {year} الذي يُستبدل بسنة التاريخ الحالية.
     */
    function C($path, $default = '') {
        $data = load_content();
        $keys = explode('.', $path);
        $v = $data;
        foreach ($keys as $k) {
            if (!is_array($v) || !array_key_exists($k, $v)) return $default;
            $v = $v[$k];
        }
        if (is_string($v)) {
            $v = str_replace('{year}', date('Y'), $v);
        }
        return $v;
    }

    function save_content($arr) {
        $file = content_path();
        $dir = dirname($file);
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        return file_put_contents($file, json_encode($arr, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !== false;
    }

    /** هل المفتاح/القيمة يمثّل صورة؟ */
    function is_image_leaf($key, $value) {
        if (preg_match('/(image|img|photo|poster|logo|banner|pic|thumb)/i', $key)) return true;
        if (is_string($value) && preg_match('/\.(svg|png|jpe?g|webp|gif|bmp|avif)$/i', $value)) return true;
        return false;
    }
}
