// ── LIKEUP Global JS ──

// Theme
function applyTheme(t) {
  document.documentElement.setAttribute('data-theme', t);
  const btn = document.getElementById('themeBtn');
  if (btn) btn.innerHTML = t === 'light' ? '🌙 Dark' : '☀️ Light';
  localStorage.setItem('likeup_theme', t);
}
function toggleTheme() {
  const cur = document.documentElement.getAttribute('data-theme') || 'dark';
  applyTheme(cur === 'dark' ? 'light' : 'dark');
}
(function() {
  const saved = localStorage.getItem('likeup_theme') || 'dark';
  applyTheme(saved);
})();

// Sidebar
function toggleSidebar() {
  const s = document.getElementById('sidebar');
  const o = document.getElementById('sidebarOverlay');
  s.classList.toggle('open');
  if (o) o.classList.toggle('visible');
}
function closeSidebar() {
  const s = document.getElementById('sidebar');
  const o = document.getElementById('sidebarOverlay');
  if (s) s.classList.remove('open');
  if (o) o.classList.remove('visible');
}

// Password toggle
function togglePwd(inputId, iconEl) {
  const input = document.getElementById(inputId);
  if (!input) return;
  if (input.type === 'password') {
    input.type = 'text';
    iconEl.textContent = '🙈';
  } else {
    input.type = 'password';
    iconEl.textContent = '👁';
  }
}

// Password strength
function checkPwdStrength(pwd) {
  let score = 0;
  if (pwd.length >= 8) score++;
  if (/[A-Z]/.test(pwd)) score++;
  if (/[a-z]/.test(pwd)) score++;
  if (/[0-9]/.test(pwd)) score++;
  if (/[^A-Za-z0-9]/.test(pwd)) score++;
  return score;
}
function renderPwdStrength(pwd, barId, textId) {
  const bar  = document.getElementById(barId);
  const text = document.getElementById(textId);
  if (!bar || !text) return;
  const score = checkPwdStrength(pwd);
  const map = [
    { w: '0%',   bg: 'transparent', label: '' },
    { w: '20%',  bg: '#ff1744', label: 'Very Weak' },
    { w: '40%',  bg: '#ffa000', label: 'Weak' },
    { w: '65%',  bg: '#ffee00', label: 'Fair' },
    { w: '85%',  bg: '#00c853', label: 'Strong' },
    { w: '100%', bg: '#00e676', label: 'Very Strong' },
  ];
  const s = map[Math.min(score, 5)];
  bar.style.width = s.w;
  bar.style.background = s.bg;
  text.textContent = s.label;
  text.style.color = s.bg;
}

// CAPTCHA simulation
window._captchaVerified = false;
function initCaptcha(boxId, checkId, inputId) {
  const box   = document.getElementById(boxId);
  const check = document.getElementById(checkId);
  const inp   = document.getElementById(inputId);
  if (!box) return;
  box.addEventListener('click', () => {
    if (window._captchaVerified) return;
    // Simulate short "thinking" delay
    check.textContent = '⌛';
    setTimeout(() => {
      check.textContent = '✓';
      check.classList.add('verified');
      if (inp) inp.value = '1';
      window._captchaVerified = true;
      box.querySelector('.captcha-text').textContent = 'Verified ✓';
    }, 800);
  });
}

// Toast
function showToast(msg, type = 'success', duration = 3500) {
  let t = document.getElementById('globalToast');
  if (!t) {
    t = document.createElement('div');
    t.id = 'globalToast';
    t.className = 'toast';
    document.body.appendChild(t);
  }
  t.className = `toast toast-${type}`;
  t.textContent = msg;
  requestAnimationFrame(() => {
    requestAnimationFrame(() => t.classList.add('show'));
  });
  clearTimeout(t._timer);
  t._timer = setTimeout(() => t.classList.remove('show'), duration);
}

// Balance toggle
function initBalanceToggle(displayId, btnId, realVal) {
  let visible = true;
  const disp = document.getElementById(displayId);
  const btn  = document.getElementById(btnId);
  if (!btn || !disp) return;
  btn.addEventListener('click', () => {
    visible = !visible;
    disp.textContent = visible ? realVal : '₦ ••••••';
    btn.innerHTML = visible ? '👁 Hide' : '👁 Show';
  });
}

// Fetch POST helper
async function postJSON(url, data) {
  const body = new URLSearchParams(data);
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: body.toString()
  });
  return res.json();
}

// Format currency
function fmtCurrency(n) {
  return '₦' + parseFloat(n).toLocaleString('en-NG', { minimumFractionDigits: 2 });
}
