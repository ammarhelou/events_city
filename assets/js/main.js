
(function() {
  const body = document.body;
  const toggle = document.getElementById('darkToggle');
  const saved = localStorage.getItem('theme-dark') === 'true';
  if (saved) body.classList.add('dark');
  if (toggle) {
    toggle.checked = saved;
    toggle.addEventListener('change', () => {
      body.classList.toggle('dark', toggle.checked);
      localStorage.setItem('theme-dark', String(toggle.checked));
    });
  }
  const btn = document.getElementById('scrollTopBtn');
  if (btn) {
    window.addEventListener('scroll', () => { btn.style.display = window.scrollY > 250 ? 'flex' : 'none'; });
    btn.addEventListener('click', (e) => { e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
  }
})();
