/* =========================================================
   main.js — JavaScript تفاعلي (Vanilla، بدون مكتبات)
   يُربط في نهاية كل صفحة قبل </body> (عبر footer.php).
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {
    initMobileMenu();        // قائمة الموبايل (hamburger)
    initNavDropdown();       // قائمة "عن الشركة" المنسدلة
    initEmploymentModal();   // Modal التوظيف العام (fetch)
    initLightbox();          // Lightbox الشهادات
    initScrollReveal();      // نظام الظهور الموحّد + العدّادات
    initSliders();           // مكوّن السلايدر الموحّد (Hero/مشاريع/شعارات)
    initProjectFilter();     // فلتر مشاريع projects.php
    initFormValidation();    // تحقق أساسي من فورم التواصل
    initSmoothScroll();      // تمرير سلس للروابط الداخلية
    initHeaderScroll();      // تغيير شكل الهيدر عند السكرول
    initTiltEffect('.tilt'); // إمالة تفاعلية (premium)
    initBgParallax();        // parallax خلفي عند السكرول
});

/* =========================================================
   إعدادات السلايدر المشتركة — نفس السرعة والآلية في كل
   سلايدرات الموقع (Hero / مشاريع / شعارات) لتجنّب التباين.
   ========================================================= */
var SLIDER_DURATION = 400;                            // مدة الانتقال (ms) — مشتركة (أسرع)
var SLIDER_EASING = 'cubic-bezier(0.22, 1, 0.36, 1)';  // منحنى ناعم — مشترك
var IS_RTL = document.documentElement.dir === 'rtl';

/* =========================================================
   createDragSlider — مكوّن سلايدر واحد قابل لإعادة الاستخدام
   - سحب مباشر بالماوس/اللمس (1:1 مع حركة المؤشر).
   - التقاط velocity عند الرفع لحساب الوجهة + منحنى ناعم للانتقال.
   - loop لانهائي حقيقي (clones)، autoplay يتوقف عند hover/drag.
   - الأسهم والـ dots والكيبورد يستخدمون نفس دالة الانتقال.
   ========================================================= */
function createDragSlider(root, options) {
    options = options || {};
    var perViewBase = parseInt(root.getAttribute('data-perview')) || options.slidesPerView || 1;
    var autoplay = parseInt(root.getAttribute('data-autoplay')) || options.autoplay || 0;
    var loop = options.loop !== false;
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var track = root.querySelector('.slider-track');
    if (!track) return null;
    var slides = Array.prototype.slice.call(track.children);
    var realCount = slides.length;
    if (realCount === 0) return null;

    // استنساخ لأجل الـ loop اللانهائي
    var clones = loop ? Math.min(perViewBase, realCount) : 0;
    if (clones > 0) {
        for (var i = 0; i < clones; i++) {
            var c = slides[realCount - 1 - i].cloneNode(true);
            c.classList.add('slider-clone'); c.setAttribute('aria-hidden', 'true');
            track.insertBefore(c, track.firstChild);
        }
        for (var j = 0; j < clones; j++) {
            var c2 = slides[j].cloneNode(true);
            c2.classList.add('slider-clone'); c2.setAttribute('aria-hidden', 'true');
            track.appendChild(c2);
        }
    }
    var all = Array.prototype.slice.call(track.children);
    var total = all.length;

    var index = clones;          // موقع أول سلايد حقيقي
    var slideW = 0, pos = 0;
    var dragging = false, startX = 0, startPos = 0, lastX = 0, lastT = 0, velocity = 0, moved = false, suppressClick = false;
    var autoTimer = null, dotsWrap = null;

    function getPerView() {
        if (window.innerWidth < 640) return 1;
        if (window.innerWidth < 992) return Math.min(2, perViewBase);
        return perViewBase;
    }
    function calc() {
        var pv = getPerView();
        slideW = root.clientWidth / pv;
        all.forEach(function (s) { s.style.width = slideW + 'px'; });
    }
    function setTransition(on) { track.style.transition = on ? ('transform ' + SLIDER_DURATION + 'ms ' + SLIDER_EASING) : 'none'; }
    function setPos(px) { track.style.transform = 'translate3d(' + px + 'px,0,0)'; pos = px; }

    function updateDots() {
        if (!dotsWrap) return;
        var active = ((index - clones) % realCount + realCount) % realCount;
        for (var k = 0; k < dotsWrap.children.length; k++) {
            dotsWrap.children[k].classList.toggle('is-active', k === active);
        }
    }
    function restartHeroProgress() {
        var scope = root.closest('.hero') || root;
        var prog = scope.querySelector('.hero-progress');
        if (!prog) return;
        prog.classList.remove('is-running');
        void prog.offsetWidth;
        prog.classList.add('is-running');
    }
    function goTo(i, anim) {
        index = i;
        setTransition(anim);
        setPos(-index * slideW);
        updateDots();
        restartHeroProgress();
    }
    function normalize() {
        if (!loop) return;
        if (index < clones) { index = index + realCount; setTransition(false); setPos(-index * slideW); }
        else if (index >= clones + realCount) { index = index - realCount; setTransition(false); setPos(-index * slideW); }
        updateDots();
    }
    track.addEventListener('transitionend', function (e) {
        if (e.propertyName === 'transform') normalize();
    });

    // ===== السحب (ماوس + لمس بنفس المنطق) =====
    function down(x) {
        setTransition(false);
        dragging = true; moved = false; suppressClick = false;
        startX = x; startPos = pos; lastX = x; lastT = performance.now(); velocity = 0;
        stopAuto(); root.classList.add('is-dragging');
    }
    function move(x) {
        if (!dragging) return;
        var dx = x - startX;
        if (Math.abs(dx) > 4) moved = true;
        setPos(startPos + dx);
        var now = performance.now(), dt = now - lastT;
        if (dt > 0) velocity = (x - lastX) / dt;
        lastX = x; lastT = now;
    }
    function up() {
        if (!dragging) return;
        dragging = false; root.classList.remove('is-dragging');
        suppressClick = moved;
        setTimeout(function () { suppressClick = false; }, 50);
        var dx = pos - startPos;
        var predicted = velocity * 180;
        var target = index;
        if (Math.abs(dx) > slideW * 0.18 || Math.abs(predicted) > slideW * 0.12) {
            target = (dx + predicted < 0) ? index + 1 : index - 1;
        }
        goTo(target, true);
        startAuto();
    }

    root.addEventListener('mousedown', function (e) { down(e.clientX); });
    window.addEventListener('mousemove', function (e) { move(e.clientX); });
    window.addEventListener('mouseup', up);
    root.addEventListener('touchstart', function (e) { down(e.touches[0].clientX); }, { passive: true });
    root.addEventListener('touchmove', function (e) {
        if (dragging) e.preventDefault();
        move(e.touches[0].clientX);
    }, { passive: false });
    root.addEventListener('touchend', up);
    track.addEventListener('click', function (e) {
        if (suppressClick) { e.preventDefault(); e.stopPropagation(); }
    }, true);

    // ===== الأسهم =====
    var prev = root.querySelector('.slider-prev');
    var next = root.querySelector('.slider-next');
    if (prev) prev.addEventListener('click', function () { goTo(index - 1, true); startAuto(); });
    if (next) next.addEventListener('click', function () { goTo(index + 1, true); startAuto(); });

    // ===== dots (تُنشأ ديناميكيًا) =====
    dotsWrap = root.querySelector('.slider-dots');
    if (!dotsWrap) {
        dotsWrap = document.createElement('div');
        dotsWrap.className = 'slider-dots';
        root.appendChild(dotsWrap);
    }
    dotsWrap.innerHTML = '';
    for (var d = 0; d < realCount; d++) {
        (function (idx) {
            var b = document.createElement('button');
            b.type = 'button'; b.className = 'slider-dot';
            b.setAttribute('aria-label', 'الانتقال للشريحة ' + (idx + 1));
            b.addEventListener('click', function () { goTo(clones + idx, true); startAuto(); });
            dotsWrap.appendChild(b);
        })(d);
    }

    // ===== لوحة المفاتيح / Accessibility =====
    root.setAttribute('tabindex', '0');
    root.setAttribute('role', 'region');
    root.setAttribute('aria-roledescription', 'carousel');
    root.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') { goTo(index + (IS_RTL ? -1 : 1), true); startAuto(); }
        else if (e.key === 'ArrowRight') { goTo(index + (IS_RTL ? 1 : -1), true); startAuto(); }
    });

    // ===== Autoplay =====
    function startAuto() {
        if (!autoplay || reduceMotion) return;
        stopAuto();
        autoTimer = setInterval(function () { goTo(index + 1, true); }, autoplay);
    }
    function stopAuto() { if (autoTimer) { clearInterval(autoTimer); autoTimer = null; } }
    root.addEventListener('mouseenter', stopAuto);
    root.addEventListener('mouseleave', startAuto);
    root.addEventListener('touchstart', stopAuto, { passive: true });

    calc();
    window.addEventListener('resize', function () { calc(); goTo(index, false); });
    goTo(index, false);
    updateDots();
    startAuto();
    return { goTo: goTo, next: function () { goTo(index + 1, true); }, prev: function () { goTo(index - 1, true); } };
}

/* initSliders — يهيّئ كل عنصر .slider بإعداداته (نفس السرعة/الآلية) */
function initSliders() {
    var sliders = document.querySelectorAll('.slider[data-slider]');
    Array.prototype.forEach.call(sliders, function (el) {
        createDragSlider(el, {});
    });
}

/* 1) initMobileMenu — تفعيل قائمة الهاتف مع دعم الـ accessibility */
function initMobileMenu() {
    var toggle = document.getElementById('navToggle');
    var nav = document.getElementById('primaryNav');
    if (!toggle || !nav) return;

    toggle.addEventListener('click', function () {
        var open = nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    // إغلاق القائمة عند الضغط على أي رابط (تجربة أفضل على الموبايل)
    nav.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            nav.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });
}

/* =========================================================
   initScrollReveal — نظام ظهور مركزي لكل الصفحات
   - Observer واحد فقط لكل العناصر (أداء أفضل).
   - يجمع بين [data-reveal] (أنيميشن CSS) و [data-count] (عدّاد).
   - stagger منطقي عبر --reveal-index لكل حاوية.
   - يفعّل مرة واحدة فقط ثم unobserve.
   - يحترم prefers-reduced-motion (إظهار فوري).
   ========================================================= */
function initScrollReveal() {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var reveals = Array.prototype.slice.call(document.querySelectorAll('[data-reveal]'));
    var counters = Array.prototype.slice.call(document.querySelectorAll('[data-count]'));

    // 1) لو تقليل الحركة: أظهر كل شيء فورًا وشغّل العدّادات على قيمتها النهائية
    if (reduceMotion) {
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
        counters.forEach(animateCounter);
        return;
    }

    // 2) stagger: رقّم العناصر المكشوفة داخل نفس الحاوية (index × 80ms)
    // نستخدم Map عشان مفتاح الحاوية يكون كائن DOM حقيقي (مش نص متصادم)
    var parentMap = new Map();
    reveals.forEach(function (el) {
        var p = el.parentElement;
        if (!parentMap.has(p)) parentMap.set(p, []);
        parentMap.get(p).push(el);
    });
    parentMap.forEach(function (arr) {
        arr.forEach(function (el, i) {
            el.style.setProperty('--reveal-index', i);
        });
    });

    // 3) Observer واحد مركزي
    if (!('IntersectionObserver' in window)) {
        // fallback: أظهر الكل وفعّل العدّادات
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
        counters.forEach(animateCounter);
        return;
    }

    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
            if (!en.isIntersecting) return;
            var el = en.target;
            if (el.hasAttribute('data-reveal')) el.classList.add('is-visible');
            if (el.hasAttribute('data-count')) animateCounter(el);
            io.unobserve(el); // مرة واحدة فقط
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -10% 0px' });

    reveals.concat(counters).forEach(function (el) { io.observe(el); });
}

/* animateCounter — عدّاد احترافي: easing غير خطي + فواصل آلاف + suffix + مدة حسب الحجم */
function animateCounter(el) {
    var target = parseFloat(el.getAttribute('data-count')) || 0;
    var suffix = el.getAttribute('data-suffix') || '';
    var fmt = function (v) { return Math.floor(v).toLocaleString('ar') + suffix; };

    // مدة تتناسب مع حجم الرقم، بحد أقصى 2000ms
    var duration = Math.min(2000, 700 + target * 4);

    var startTs = null;
    function step(ts) {
        if (startTs === null) startTs = ts;
        var p = Math.min((ts - startTs) / duration, 1);
        var eased = 1 - Math.pow(2, -10 * p); // easeOutExpo
        if (p >= 1) eased = 1;                // ضمان الوصول الدقيق للنهاية
        el.textContent = fmt(target * eased);
        if (p < 1) requestAnimationFrame(step);
        else el.textContent = fmt(target);
    }
    requestAnimationFrame(step);
}

/* 3+4) initProjectFilter — فلترة كروت المشاريع + highlighted الزرار النشط */
function initProjectFilter() {
    var bar = document.getElementById('projectFilter');
    var grid = document.getElementById('projectsGrid');
    if (!bar || !grid) return;

    var btns = bar.querySelectorAll('.filter-btn');
    var cards = grid.querySelectorAll('.project-card');

    btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            // 4) active state للزرار المختار
            btns.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');

            var filter = btn.getAttribute('data-filter');

            cards.forEach(function (card) {
                var match = (filter === 'all' || card.getAttribute('data-category') === filter);
                if (match) {
                    card.classList.remove('is-hidden');
                    card.style.opacity = '0';
                    requestAnimationFrame(function () { card.style.opacity = '1'; });
                } else {
                    card.style.opacity = '0';
                    setTimeout(function () { card.classList.add('is-hidden'); }, 200);
                }
            });
        });
    });
}

/* 5) initFormValidation — تحقق أساسي على العميل قبل الإرسال (UX فقط) */
function initFormValidation() {
    var form = document.querySelector('form[action*="send-mail"]');
    if (!form) return;

    var name = form.querySelector('#name');
    var email = form.querySelector('#email');
    var message = form.querySelector('#message');

    function showError(field, msg) {
        if (!field) return;
        var group = field.closest('.form-group');
        if (!group) return;
        var old = group.querySelector('.form-error');
        if (old) old.remove();
        if (msg) {
            var span = document.createElement('span');
            span.className = 'form-error';
            span.textContent = msg;
            group.appendChild(span);
            field.setAttribute('aria-invalid', 'true');
        } else {
            field.removeAttribute('aria-invalid');
        }
    }

    form.addEventListener('submit', function (e) {
        var ok = true;

        if (!name.value.trim()) { showError(name, 'الرجاء إدخال الاسم.'); ok = false; }
        else showError(name, '');

        if (!email.value.trim()) { showError(email, 'الرجاء إدخال البريد الإلكتروني.'); ok = false; }
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            showError(email, 'صيغة البريد الإلكتروني غير صحيحة.'); ok = false;
        } else showError(email, '');

        if (!message.value.trim()) { showError(message, 'الرجاء إدخال الرسالة.'); ok = false; }
        else showError(message, '');

        // لو في خطأ: نمنع الإرسال ونعرض الرسائل. لو تمام: نسيبه يكمل للـ PHP.
        if (!ok) e.preventDefault();
    });
}

/* 6) initSmoothScroll — تمرير سلس للروابط الداخلية (مع تعويض الهيدر الثابت) */
function initSmoothScroll() {
    var header = document.getElementById('siteHeader');
    var offset = header ? header.offsetHeight : 0;

    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        var href = link.getAttribute('href');
        if (href.length <= 1) return; // تجاهل الروابط الفارغة مثل "#"
        link.addEventListener('click', function (e) {
            var target = document.querySelector(href);
            if (!target) return;
            e.preventDefault();
            var top = target.getBoundingClientRect().top + window.pageYOffset - offset - 10;
            window.scrollTo({ top: top, behavior: 'smooth' });
        });
    });
}

/* 7) initHeaderScroll — الهيدر يضيف ظلًا وحافة عند السكرول لأسفل */
function initHeaderScroll() {
    var header = document.getElementById('siteHeader');
    if (!header) return;

    function onScroll() {
        if (window.pageYOffset > 10) header.classList.add('scrolled');
        else header.classList.remove('scrolled');
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

/* =========================================================
   initNavDropdown — قائمة "عن الشركة" المنسدلة
   - تبديل الظهور عند الضغط (موبايل + وصولية)، وإغلاق عند الضغط خارجها.
   - على سطح المكتب يظهر عند المرور (يتولاه CSS).
   ========================================================= */
function initNavDropdown() {
    var dropdowns = document.querySelectorAll('.nav-has-dropdown');
    dropdowns.forEach(function (li) {
        var toggle = li.querySelector('.nav-dropdown-toggle');
        if (!toggle) return;

        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = li.classList.toggle('open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        // إغلاق القائمة الفرعية عند الضغط على أحد روابطها
        li.querySelectorAll('.nav-dropdown a').forEach(function (link) {
            link.addEventListener('click', function () {
                li.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    });

    // إغلاق كل القوائم المنسدلة عند الضغط في أي مكان خارجها
    document.addEventListener('click', function (e) {
        dropdowns.forEach(function (li) {
            if (!li.contains(e.target)) {
                li.classList.remove('open');
                var t = li.querySelector('.nav-dropdown-toggle');
                if (t) t.setAttribute('aria-expanded', 'false');
            }
        });
    });
}

/* =========================================================
   initEmploymentModal — Modal التوظيف العام
   - يُفتح من أي صفحة عبر [data-open-modal].
   - يُرسل عبر fetch بـ FormData إلى includes/apply-job.php ويستقبل JSON.
   - يحترم prefers-reduced-motion (لا أنيميشن) ويبقى مغلقًا عند تعطيل JS.
   ========================================================= */
function initEmploymentModal() {
    var modal = document.getElementById('employmentModal');
    if (!modal) return;

    var form = document.getElementById('employmentForm');
    var feedback = document.getElementById('employmentFeedback');
    var submitBtn = document.getElementById('employmentSubmit');
    var lastFocused = null;

    function openModal(id) {
        if (id !== modal.id) return;
        lastFocused = document.activeElement;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        // أغلق قائمة الموبايل إن كانت مفتوحة
        var nav = document.getElementById('primaryNav');
        var toggle = document.getElementById('navToggle');
        if (nav && nav.classList.contains('open')) {
            nav.classList.remove('open');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        }
        var first = form ? form.querySelector('input, select, textarea, button') : null;
        if (first) first.focus();
    }
    function closeModal() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
    }

    document.querySelectorAll('[data-open-modal]').forEach(function (btn) {
        btn.addEventListener('click', function () { openModal(btn.getAttribute('data-open-modal')); });
    });
    modal.querySelectorAll('[data-close-modal]').forEach(function (el) {
        el.addEventListener('click', closeModal);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
    });

    if (!form) return;

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (feedback) { feedback.hidden = true; feedback.className = 'form-feedback'; feedback.textContent = ''; }

        // تحقق أساسي على العميل
        var required = form.querySelectorAll('[required]');
        var ok = true;
        required.forEach(function (f) {
            if (!f.value || (f.type === 'file' && !f.files.length)) { f.setAttribute('aria-invalid', 'true'); ok = false; }
            else f.removeAttribute('aria-invalid');
        });
        if (!ok) {
            showModalFeedback('الرجاء تعبئة الحقول المطلوبة (*).', 'error');
            return;
        }

        var data = new FormData(form);
        if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'جارٍ الإرسال…'; }

        fetch(form.getAttribute('action'), {
            method: 'POST',
            body: data,
            headers: { 'X-Requested-With': 'fetch' }
        })
        .then(function (res) { return res.json(); })
        .then(function (json) {
            if (json.status === 'success') {
                showModalFeedback(json.message, 'success');
                form.reset();
                setTimeout(closeModal, 1800);
            } else {
                showModalFeedback(json.message || 'تعذر الإرسال، حاول مرة أخرى.', 'error');
            }
        })
        .catch(function () {
            showModalFeedback('تعذر الاتصال بالخادم، تحقق من اتصالك وحاول مرة أخرى.', 'error');
        })
        .finally(function () {
            if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'إرسال الطلب'; }
        });
    });

    function showModalFeedback(msg, type) {
        if (!feedback) return;
        feedback.hidden = false;
        feedback.className = 'form-feedback ' + type;
        feedback.textContent = msg;
    }
}

/* =========================================================
   initLightbox — عارض الصور العام (شهادات)
   - يفتح من أي عنصر [data-lightbox]، ويدعم التنقل السابق/التالي.
   ========================================================= */
function initLightbox() {
    var box = document.getElementById('siteLightbox');
    if (!box) return;

    var media = document.getElementById('lightboxMedia');
    var caption = document.getElementById('lightboxCaption');
    var prevBtn = document.getElementById('lightboxPrev');
    var nextBtn = document.getElementById('lightboxNext');
    var items = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox]'));
    if (!items.length) return;
    var current = 0;
    var lastFocused = null;

    function show(i) {
        current = (i + items.length) % items.length;
        var el = items[current];
        var title = el.getAttribute('data-lb-title') || '';
        var desc = el.getAttribute('data-lb-desc') || '';
        var img = el.getAttribute('data-lb-img');
        if (img) {
            media.innerHTML = '<img src="' + img + '" alt="' + title.replace(/"/g, '') + '">';
        } else {
            // لا صورة تجريبية: نعرض نصًا بديلًا
            media.textContent = title || 'صورة الشهادة';
        }
        caption.textContent = desc ? (title + ' — ' + desc) : title;
        if (prevBtn) prevBtn.style.display = items.length > 1 ? '' : 'none';
        if (nextBtn) nextBtn.style.display = items.length > 1 ? '' : 'none';
    }
    function open(i) {
        lastFocused = document.activeElement;
        show(i);
        box.classList.add('open');
        box.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
    function close() {
        box.classList.remove('open');
        box.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
    }

    items.forEach(function (el, i) {
        el.addEventListener('click', function () { open(i); });
    });
    box.querySelectorAll('[data-close-lightbox]').forEach(function (el) {
        el.addEventListener('click', close);
    });
    if (prevBtn) prevBtn.addEventListener('click', function () { show(current - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { show(current + 1); });
    document.addEventListener('keydown', function (e) {
        if (!box.classList.contains('open')) return;
        if (e.key === 'Escape') close();
        else if (e.key === 'ArrowLeft') show(current + (IS_RTL ? -1 : 1));
        else if (e.key === 'ArrowRight') show(current + (IS_RTL ? 1 : -1));
    });
}

/* =========================================================
   initTiltEffect — إمالة تفاعلية 3D (premium)
   - يُطبَّق على العناصر المطابقة للمحدِّد (افتراضيًا .tilt).
   - معطّل على اللمس وعند reduced-motion.
   ========================================================= */
function initTiltEffect(selector) {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var canHover = window.matchMedia('(hover: hover)').matches;
    if (reduceMotion || !canHover) return;

    var els = document.querySelectorAll(selector || '.tilt');
    els.forEach(function (el) {
        var max = 8; // أقصى زاوية إمالة (درجة)
        el.addEventListener('mousemove', function (e) {
            var r = el.getBoundingClientRect();
            var px = (e.clientX - r.left) / r.width - 0.5;
            var py = (e.clientY - r.top) / r.height - 0.5;
            var ry = px * max * 2;
            var rx = -py * max * 2;
            el.style.transform = 'perspective(800px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg)';
        });
        el.addEventListener('mouseleave', function () {
            el.style.transform = 'perspective(800px) rotateX(0) rotateY(0)';
        });
    });
}

/* =========================================================
   initBgParallax — parallax خلفي خفيف عند السكرول
   - يُطبَّق على [data-parallax] (القيمة = سرعة التحرك).
   - معطّل عند reduced-motion.
   ========================================================= */
function initBgParallax() {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion) return;

    var els = Array.prototype.slice.call(document.querySelectorAll('[data-parallax]'));
    if (!els.length) return;
    var ticking = false;

    function update() {
        var y = window.pageYOffset;
        els.forEach(function (el) {
            var speed = parseFloat(el.getAttribute('data-parallax')) || 0.1;
            el.style.transform = 'translate3d(0,' + (y * speed).toFixed(1) + 'px,0)';
        });
        ticking = false;
    }
    function onScroll() {
        if (!ticking) { window.requestAnimationFrame(update); ticking = true; }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    update();
}

/* =========================================================
   Hero Parallax — أُزيل: الـ Hero صار سلايدر قابل للسحب (createDragSlider)
   ========================================================= */
