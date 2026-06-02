// =============================================
// ANKIT GANGWAR PORTFOLIO — portfolio.js
// =============================================

// ── LOADER ──
window.addEventListener('load', () => {
  setTimeout(() => {
    const loader = document.getElementById('loader');
    if (loader) loader.classList.add('hide');
    setTimeout(() => { if (loader) loader.remove(); }, 400);
  }, 900);
});

// ── CUSTOM CURSOR ──
const cursor = document.getElementById('cursor');
const cursorDot = document.getElementById('cursorDot');
if (cursor && cursorDot) {
  let mx = 0, my = 0, cx = 0, cy = 0;
  document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; });
  function animateCursor() {
    cx += (mx - cx) * 0.5;
    cy += (my - cy) * 0.7;
    cursor.style.left = cx + 'px';
    cursor.style.top  = cy + 'px';
    cursorDot.style.left = mx + 'px';
    cursorDot.style.top  = my + 'px';
    requestAnimationFrame(animateCursor);
  }
  animateCursor();
  document.querySelectorAll('a, button, .cert-card, .project-card, .tl-card').forEach(el => {
    el.addEventListener('mouseenter', () => cursor.style.transform = 'translate(-50%,-50%) scale(1.6)');
    el.addEventListener('mouseleave', () => cursor.style.transform = 'translate(-50%,-50%) scale(1)');
  });
}

// ── NAVBAR SCROLL ──
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  if (window.scrollY > 60) navbar.classList.add('scrolled');
  else navbar.classList.remove('scrolled');
  highlightNav();
});

// ── HAMBURGER MENU ──
const hamburger = document.getElementById('hamburger');
const navLinks  = document.getElementById('navLinks');
if (hamburger) {
  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('open');
    const spans = hamburger.querySelectorAll('span');
    spans[0].style.transform = navLinks.classList.contains('open') ? 'rotate(45deg) translate(5px,5px)' : '';
    spans[1].style.opacity   = navLinks.classList.contains('open') ? '0' : '1';
    spans[2].style.transform = navLinks.classList.contains('open') ? 'rotate(-45deg) translate(5px,-5px)' : '';
  });
  document.querySelectorAll('.nav-link').forEach(l => {
    l.addEventListener('click', () => { navLinks.classList.remove('open'); });
  });
}

// ── ACTIVE NAV HIGHLIGHT ──
function highlightNav() {
  const sections = document.querySelectorAll('section[id], div[id]');
  const links    = document.querySelectorAll('.nav-link');
  let current = '';
  sections.forEach(sec => {
    if (window.scrollY >= sec.offsetTop - 120) current = sec.getAttribute('id');
  });
  links.forEach(l => {
    l.classList.remove('active');
    if (l.getAttribute('href') === '#' + current) l.classList.add('active');
  });
}

// ── SMOOTH SCROLL ──
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
  });
});

// ── SCROLL REVEAL ──
const revealObserver = new IntersectionObserver(entries => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('visible'), i * 80);
    }
  });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// ── COUNTER ANIMATION ──
function animateCounter(el) {
  const target = parseInt(el.getAttribute('data-target'));
  const duration = 1500;
  const step = target / (duration / 16);
  let current = 0;
  const timer = setInterval(() => {
    current += step;
    if (current >= target) { el.textContent = target + '+'; clearInterval(timer); }
    else el.textContent = Math.floor(current);
  }, 16);
}

const counterObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.querySelectorAll('.stat-num').forEach(animateCounter);
      counterObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });

const statsSection = document.querySelector('.about-stats');
if (statsSection) counterObserver.observe(statsSection);

// ── TILT EFFECT ON CARDS ──
document.querySelectorAll('.project-card, .tl-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const rect = card.getBoundingClientRect();
    const x = (e.clientX - rect.left) / rect.width  - 0.5;
    const y = (e.clientY - rect.top)  / rect.height - 0.5;
    card.style.transform = `perspective(600px) rotateY(${x*6}deg) rotateX(${-y*6}deg) translateY(-4px)`;
  });
  card.addEventListener('mouseleave', () => {
    card.style.transform = '';
  });
});

// ── TYPED TEXT EFFECT (Hero tagline) ──
const tagline = document.querySelector('.hero-tagline');
if (tagline) {
  const texts = ['MCA Student', 'Web Developer', 'Educator', 'AI Enthusiast', 'Problem Solver'];
  let idx = 0, charIdx = 0, deleting = false;
  function typeText() {
    const word = texts[idx];
    if (!deleting) {
      tagline.textContent = word.slice(0, ++charIdx) + ' · Bareilly, UP';
      if (charIdx === word.length) { deleting = true; setTimeout(typeText, 1000); return; }
    } else {
      tagline.textContent = word.slice(0, --charIdx) + ' · Bareilly, UP';
      if (charIdx === 0) { deleting = false; idx = (idx + 1) % texts.length; }
    }
    setTimeout(typeText, deleting ? 35 : 60);
  }
  setTimeout(typeText, 1000);
}
document.querySelectorAll('.c-pill').forEach(p => {
  p.addEventListener('click', () => {
    document.querySelectorAll('.c-pill').forEach(x => x.classList.remove('on'));
    p.classList.add('on');
    document.getElementById('opp_type').value = p.dataset.val;
  });
});

async function sendContactForm() {
  const btn   = document.getElementById('c_btn');
  const name  = document.getElementById('c_name').value.trim();
  const email = document.getElementById('c_email').value.trim();
  const msg   = document.getElementById('c_msg').value.trim();

  if (!name || !email || !msg) { cToast('Name, email aur message bharo.','err'); return; }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { cToast('Valid email dalo.','err'); return; }

  btn.disabled = true;
  btn.innerHTML = '<div class="c-spin"></div><span>Sending...</span>';

  const data = new FormData();
  data.append('from_name',  name);
  data.append('from_email', email);
  data.append('company',    document.getElementById('c_company').value.trim());
  data.append('role',       document.getElementById('c_role').value.trim());
  data.append('opp_type',   document.getElementById('opp_type').value);
  data.append('message',    msg);

  try {
    const res  = await fetch('contact.php', { method: 'POST', body: data });
    const json = await res.json();
    if (json.success) {
      cToast('✓ Sent! Reply karunga jaldi.', 'ok');
      ['c_name','c_email','c_company','c_role','c_msg'].forEach(id => document.getElementById(id).value = '');
    } else {
      cToast(json.msg || 'Error aaya. Try again.', 'err');
    }
  } catch(e) {
    cToast('XAMPP chalu hai? Server connect nahi hua.', 'err');
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<span id="c_btntxt">Send Message</span><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z"/></svg>';
  }
}

function cToast(msg, type) {
  const t = document.getElementById('c_toast');
  t.textContent = msg;
  t.className = 'c-toast ' + type + ' show';
  setTimeout(() => t.classList.remove('show'), 4000);
}