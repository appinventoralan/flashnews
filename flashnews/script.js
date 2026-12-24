document.addEventListener('DOMContentLoaded', () => {
    // Scroll Reveal with Stagger
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry, idx) => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const delay = el.classList.contains('post-card') ? (idx % 3) * 80 : 0;
                    setTimeout(() => el.classList.add('is-visible'), delay);
                    obs.unobserve(el);
                }
            });
        }, { threshold: 0.1 });

        revealEls.forEach(el => observer.observe(el));
    } else {
        revealEls.forEach(el => el.classList.add('is-visible'));
    }

    // Featured Slider
    const slides = document.querySelectorAll('.slide-item');
    const dots = document.querySelectorAll('.slider-dot');
    const prevBtn = document.getElementById('sliderPrev');
    const nextBtn = document.getElementById('sliderNext');
    let currentSlide = 0;
    let sliderTimer;

    function goToSlide(index) {
        if (!slides.length) return;
        slides[currentSlide].classList.remove('active');
        if (dots[currentSlide]) dots[currentSlide].classList.remove('active');

        currentSlide = (index + slides.length) % slides.length;

        slides[currentSlide].classList.add('active');
        if (dots[currentSlide]) dots[currentSlide].classList.add('active');
    }

    function startSlider() {
        if (slides.length > 1) {
            sliderTimer = setInterval(() => goToSlide(currentSlide + 1), 6000);
        }
    }

    function resetSlider() {
        clearInterval(sliderTimer);
        startSlider();
    }

    if (prevBtn && nextBtn && slides.length > 1) {
        prevBtn.addEventListener('click', () => { goToSlide(currentSlide - 1); resetSlider(); });
        nextBtn.addEventListener('click', () => { goToSlide(currentSlide + 1); resetSlider(); });
        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                goToSlide(parseInt(dot.getAttribute('data-slide'), 10));
                resetSlider();
            });
        });
        startSlider();
    }

    // Segmented Recent / Popular Tabs
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-tab');
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanels.forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(`tab-${target}`).classList.add('active');
        });
    });

    // Chatbot Widget with Typing Animation
    const toggle = document.getElementById('chatbotToggle');
    const closeBtn = document.getElementById('chatbotClose');
    const win = document.getElementById('chatbotWindow');
    const form = document.getElementById('chatbotForm');
    const input = document.getElementById('chatbotInput');
    const messages = document.getElementById('chatbotMessages');
    const chips = document.querySelectorAll('.chat-chip');

    if (toggle && win) {
        toggle.addEventListener('click', () => {
            win.classList.toggle('open');
            if (win.classList.contains('open')) {
                setTimeout(() => input.focus(), 200);
            }
        });
        closeBtn.addEventListener('click', () => win.classList.remove('open'));
    }

    function addMessage(html, sender = 'bot') {
        const div = document.createElement('div');
        div.className = `chat-msg ${sender}`;
        div.innerHTML = html;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
        return div;
    }

    function showTyping() {
        return addMessage('<div class="typing-indicator"><span></span><span></span><span></span></div>', 'bot');
    }

    function handleQuery(text) {
        const q = text.trim();
        if (!q) return;
        addMessage(q, 'user');

        const typingEl = showTyping();
        const lower = q.toLowerCase();

        setTimeout(() => {
            typingEl.remove();
            if (lower.includes('latest') || lower.includes('recent') || lower.includes('headline')) {
                const posts = (window.flashNewsData && flashNewsData.recentPosts) || [];
                if (posts.length > 0) {
                    const list = posts.map(p => `&bull; <a href="${p.url}" style="color:var(--blue);font-weight:600;">${p.title}</a>`).join('<br>');
                    addMessage(`Here are the latest stories:<br>${list}`);
                } else {
                    addMessage('No recent posts published yet.');
                }
            } else if (lower.includes('help') || lower.includes('how')) {
                addMessage('Type any keyword (like "tech", "sports", or "world") and I will give you a direct search link across all articles.');
            } else {
                const searchBase = (window.flashNewsData && flashNewsData.searchUrl) || '/?s=';
                addMessage(`Search FlashNews for <strong>"${q}"</strong>:<br><a href="${searchBase}${encodeURIComponent(q)}" style="color:var(--blue);font-weight:600;">View results &rsaquo;</a>`);
            }
        }, 500);
    }

    if (form) {
        form.addEventListener('submit', e => {
            e.preventDefault();
            handleQuery(input.value);
            input.value = '';
        });
    }

    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            handleQuery(chip.getAttribute('data-query'));
        });
    });
});
