/**
 * مؤسسة مدار الأرض للتخليص الجمركي
 * Core Application JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Menu / Drawer Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    if (mobileMenuBtn && typeof window.openMobileDrawer === 'function') {
        mobileMenuBtn.addEventListener('click', window.openMobileDrawer);
        mobileMenuBtn.addEventListener('touchend', window.openMobileDrawer);
    }

    // 2. Auto dismiss flash alerts
    const alerts = document.querySelectorAll('.flash-alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 7000);
    });

    // 3. OTP Countdown Timer
    const otpTimerEl = document.getElementById('otp-countdown');
    const resendBtn = document.getElementById('resend-otp-btn');
    if (otpTimerEl && resendBtn) {
        let secondsLeft = 60;
        resendBtn.disabled = true;
        resendBtn.classList.add('opacity-50', 'cursor-not-allowed');

        const interval = setInterval(() => {
            secondsLeft--;
            otpTimerEl.textContent = `${secondsLeft} ثانية`;
            if (secondsLeft <= 0) {
                clearInterval(interval);
                otpTimerEl.textContent = 'يمكنك إعادة الإرسال الآن';
                resendBtn.disabled = false;
                resendBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }, 1000);
    }

    // 4. File input validation & filename preview
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function () {
            const previewEl = document.getElementById(this.id + '_preview') || this.parentElement.querySelector('.file-preview');
            if (this.files && this.files[0]) {
                const file = this.files[0];
                const maxBytes = 10 * 1024 * 1024; // 10MB
                if (file.size > maxBytes) {
                    alert('حجم الملف المحدد (' + (file.size / (1024 * 1024)).toFixed(1) + ' ميجابايت) أكبر من الحد الأقصى المسموح به (10 ميجابايت).');
                    this.value = '';
                    if (previewEl) previewEl.textContent = '';
                    return;
                }
                if (previewEl) {
                    previewEl.textContent = `الملف المختار: ${file.name} (${(file.size / 1024).toFixed(0)} كيلوبايت)`;
                    previewEl.classList.remove('hidden');
                }
            }
        });
    });

    // 5. Modal dialog open/close helpers
    window.openModal = function (id) {
        const m = document.getElementById(id);
        if (m) {
            m.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    };

    window.closeModal = function (id) {
        const m = document.getElementById(id);
        if (m) {
            m.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    };

    // 6. Professional Scroll-Reveal Animations
    const observerOptions = {
        root: null,
        rootMargin: '0px 0px -40px 0px',
        threshold: 0.08
    };

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('reveal-visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.reveal-init, [data-reveal]').forEach(el => {
        el.classList.add('reveal-init');
        revealObserver.observe(el);
    });

    // 7. Dynamic Navbar Elevation on Scroll
    const navGlass = document.querySelector('header .glass-nav');
    if (navGlass) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navGlass.classList.add('shadow-xl', 'bg-white/95', 'border-slate-300/80');
            } else {
                navGlass.classList.remove('shadow-xl', 'bg-white/95', 'border-slate-300/80');
            }
        }, { passive: true });
    }
});

// Helper for Quote PDF File Selection Preview
window.handleQuotePdfSelect = function (input) {
    const prompt = document.getElementById('pdf_prompt');
    const info = document.getElementById('pdf_selected_info');
    const nameEl = document.getElementById('pdf_filename');
    const sizeEl = document.getElementById('pdf_filesize');

    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (!file.name.toLowerCase().endsWith('.pdf') && file.type !== 'application/pdf') {
            alert('يرجى اختيار ملف بصيغة PDF فقط.');
            input.value = '';
            if (prompt) prompt.classList.remove('hidden');
            if (info) info.classList.add('hidden');
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            alert('حجم الملف (' + (file.size / (1024 * 1024)).toFixed(1) + ' MB) يتجاوز الحد الأقصى المسموح به (10 ميجابايت).');
            input.value = '';
            if (prompt) prompt.classList.remove('hidden');
            if (info) info.classList.add('hidden');
            return;
        }
        if (nameEl) nameEl.textContent = file.name;
        if (sizeEl) sizeEl.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
        if (prompt) prompt.classList.add('hidden');
        if (info) {
            info.classList.remove('hidden');
            info.classList.add('flex');
        }
    }
};

// Global Horizontal Smooth Scroll Controller (Supports RTL & LTR)
window.scrollTrack = function (trackId, dir) {
    const el = document.getElementById(trackId);
    if (!el) return;
    const isRtl = document.documentElement.dir === 'rtl' || document.body.dir === 'rtl';
    const item = el.querySelector('article, div.shrink-0, div.interactive-card');
    const step = item ? (item.offsetWidth + 24) : 340;
    const amount = (dir * step) * (isRtl ? -1 : 1);
    el.scrollBy({ left: amount, behavior: 'smooth' });
};

