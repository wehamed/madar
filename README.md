# شركة الاتحاد للمقاولات والإنشاءات

موقع تعريفي لشركة مقاولات وإنشاءات خليجية — 5 صفحات (HTML5 / CSS3 / JavaScript Vanilla / PHP بدون فريمورك)، عربي بالكامل واتجاه RTL.

## هيكل الملفات

```
/ (جذر المشروع)
├── assets/
│   ├── css/style.css        # نظام التصميم (Design Tokens) + كل ستايلات الصفحات
│   ├── js/main.js           # كل التفاعلات (Vanilla JS، بدون مكتبات)
│   └── images/              # (فاضي) ضع هنا الصور الحقيقية
├── includes/
│   ├── header.php           # هيدر + تنقل (active state) — يُضاف في بداية كل صفحة
│   ├── footer.php           # فوتر + سوشيال + ربط main.js — يُضاف في نهاية كل صفحة
│   └── send-mail.php        # معالجة فورم التواصل (CSRF + honeypot + mail())
├── index.php                # الرئيسية
├── about.php                # معلومات عنا
├── projects.php             # مشاريعنا
├── branches.php             # فروعنا
├── contact.php              # اتصل بنا (فورم PHP فعلي)
├── test.php                 # صفحة تجريبية للهيدر/الفوتر (تُحذف قبل النشر)
└── README.md
```

## التشغيل محليًا

المشروع يحتاج خادم PHP (الفورم وفيه منطق PHP حقيقي). من داخل مجلد المشروع:

```bash
# من سطر الأوامر داخل مجلد المشروع
php -S localhost:8000
```

ثم افتح المتصفح على:

- http://localhost:8000/index.php
- http://localhost:8000/about.php
- http://localhost:8000/projects.php
- http://localhost:8000/branches.php
- http://localhost:8000/contact.php

> ملاحظة: دالة `mail()` قد لا تعمل على بيئة التطوير المحلية بدون إعداد SMTP؛ راجع قسم "الإعدادات المطلوبة" أدناه.

## نظام التصميم (ملخص)

- **الألوان:** كحلي/ستيل (`--navy-900` `#0B2545`، `--steel-700` `#1B4B7A`) كلون أساسي، كهرماني (`--amber-500` `#E8A33D`) كأكسنت صغير، رمادي خرساني للنصوص، أبيض/off-white للخلفيات.
- **الخطوط:** `Tajawal` (عناوين) + `IBM Plex Sans Arabic` (متن) من Google Fonts.
- **الـ Signature Element:** نمط خطوط قطرية (Blueprint Hatching) `.bp-hatch`.
- **الحركات:** نظام ظهور مركزي عند السكرول (`[data-reveal]` + observer واحد)، عدّادات بـ easeOutExpo، Parallax للـ Hero بالماوس (lerp داخل RAF).

## الإعدادات المطلوبة قبل النشر

1. **إيميل الاستقبال:** غيّر `'info@example.com'` في `includes/send-mail.php` لإيميل الشركة الحقيقي.
2. **إرسال البريد:** `mail()` تحتاج إعداد `sendmail`/`SMTP` في `php.ini` (أو استضافة مشتركة مضبوطة مسبقًا). الأفضل استبدالها بـ **PHPMailer + SMTP** (مشروح كـ TODO أعلى `send-mail.php`).
3. **DNS:** أضف سجلات **SPF/DKIM** لئلا تذهب الرسائل إلى Spam.
4. **الصور:** ضع الصور الحقيقية في `assets/images/` بالأسماء المذكورة في TODOs أدناه.
5. **الشعار:** استبدل نص "الاتحاد" في `header.php` بشعار حقيقي (SVG/PNG).
6. **روابط السوشيال:** بدّل `href="#"` في `footer.php` بروابط حسابات الشركة.
7. **إحداثيات الخرائط:** الإحداثيات في `branches.php` و`contact.php` تقريبية لكل مدينة — بدّلها بمواقع الفروع الدقيقة.

## قائمة الـ TODO (محتوى مؤقت يجب استبداله قبل النشر)

**نصوص ومحتوى:**
- `about.php:31` — فقرة "من نحن" (حشو مؤقت).
- `about.php:33-34` — سنة التأسيس `2010م` افتراضية (استبدل بالسنة الحقيقية).
- `about.php:45,50` — الرؤية والرسالة (حشو مؤقت).
- `about.php:103,106` — اقتباس وكلمة رئيس مجلس الإدارة + الاسم/المنصب (افتراضية).
- `contact.php:99` — عنوان الشركة في بيانات التواصل.
- `contact.php:121` — ساعات العمل.
- `branches.php` (الأسطر 34،47،60،73،86،99) — عناوين الفروع الستة (نصوص افتراضية).

**صور وميديا:**
- `index.php:13` — طبقات الـ Hero (`hero-layer-1-sky.jpg` / `hero-layer-2-crane.jpg` / `hero-layer-3-detail.jpg`): حاليًا تدرّجات لونية مؤقتة.
- كل عناصر `.img-ph` (صور المشاريع/الرئيس/التعريف) هي placeholders — استبدلها بصور حقيقية.
- `header.php` — شعار نصي مؤقت (استبدله بصورة شعار).

**منطق/إعدادات:**
- `includes/send-mail.php:5` — تحسين مستقبلي: استبدال `mail()` بـ PHPMailer + SMTP.
- `includes/send-mail.php:65` — إيميل الاستقبال `info@example.com`.

**ملفات للحذف قبل النشر:**
- `test.php` — صفحة تجريبية للهيدر/الفوتر (مشروح كـ TODO بداخلها).

## نقاط تقنية

- **الوصولية:** `prefers-reduced-motion` يُعطّل كل الحركات، تبويب لوحة المفاتيح له `outline` واضح، الـ honeypot والـ CSRF يحميان الفورم.
- **الأداء:** كل الحركات عبر `transform`/`opacity` (GPU)، Observer واحد مركزي، حلقة RAF تتوقف خارج الشاشة.
- **الأمان:** `htmlspecialchars()` + `trim()` لكل المدخلات، `filter_var(FILTER_VALIDATE_EMAIL)`، `hash_equals()` للـ CSRF، نمط PRG يمنع إعادة الإرسال عند الريفريش.
