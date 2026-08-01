// ── Navbar scroll effect ──────────────────────────
const navbar = document.getElementById('navbar');
if (navbar) {
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
  });
}

// ── Mobile nav toggle ─────────────────────────────
const navToggle = document.getElementById('nav-toggle');
const navLinks  = document.getElementById('nav-links');
if (navToggle && navLinks) {
  navToggle.addEventListener('click', () => {
    navLinks.classList.toggle('open');
    navToggle.classList.toggle('open');
  });
}

// ── FAQ Accordion ─────────────────────────────────
document.querySelectorAll('.faq-question').forEach(q => {
  q.addEventListener('click', () => {
    const item = q.closest('.faq-item');
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
  });
});

// ── Scroll reveal ─────────────────────────────────
const revealEls = document.querySelectorAll('.service-card, .why-item, .hero-card, .kpi-card, .scroll-reveal, .scroll-reveal-left, .scroll-reveal-right, .scroll-reveal-zoom');
const io = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('active');
      io.unobserve(e.target);
    }
  });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

revealEls.forEach(el => {
  if (!el.classList.contains('scroll-reveal') && 
      !el.classList.contains('scroll-reveal-left') && 
      !el.classList.contains('scroll-reveal-right') && 
      !el.classList.contains('scroll-reveal-zoom')) {
    el.classList.add('scroll-reveal');
  }
  io.observe(el);
});

// ── Auto-dismiss flash messages ───────────────────
const flash = document.getElementById('alert-flash');
if (flash) {
  setTimeout(() => {
    flash.style.opacity = '0';
    flash.style.transform = 'translateX(20px)';
    flash.style.transition = 'all 0.4s ease';
    setTimeout(() => flash.remove(), 400);
  }, 4000);
}

// ── Counter animation ─────────────────────────────
function animateCounter(el) {
  const target = parseInt(el.dataset.target || el.textContent, 10);
  if (isNaN(target)) return;
  let current = 0;
  const step  = Math.ceil(target / 40);
  const timer = setInterval(() => {
    current = Math.min(current + step, target);
    el.textContent = current + (el.dataset.suffix || '');
    if (current >= target) clearInterval(timer);
  }, 30);
}
const counters = document.querySelectorAll('[data-counter]');
const counterIO = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) { animateCounter(e.target); counterIO.unobserve(e.target); } });
});
counters.forEach(c => counterIO.observe(c));
