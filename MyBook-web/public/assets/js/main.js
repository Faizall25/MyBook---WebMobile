// main.js — minimal interactions
document.addEventListener('DOMContentLoaded', () => {
  // modal
  const openBtn = document.getElementById('openCreateModal');
  const backdrop = document.getElementById('modalBackdrop');
  const closeModalBtns = document.querySelectorAll('.modal-close');

  if (openBtn && backdrop) {
    openBtn.addEventListener('click', () => {
      backdrop.style.display = 'flex';
    });
    closeModalBtns.forEach((b) => b.addEventListener('click', () => (backdrop.style.display = 'none')));
    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) backdrop.style.display = 'none';
    });
  }

  // three dot menu toggle
  document.querySelectorAll('.menu-toggle').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const menu = btn.nextElementSibling;
      if (!menu) return;
      // hide any other
      document.querySelectorAll('.menu').forEach((m) => {
        if (m !== menu) m.style.display = 'none';
      });
      menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    });
  });

  // hide menu on doc click
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.menu') && !e.target.closest('.menu-toggle')) {
      document.querySelectorAll('.menu').forEach((m) => (m.style.display = 'none'));
    }
  });

  // Toast if query param ?created=1 or ?updated=1 or ?deleted=1
  const showToast = (msg) => {
    const t = document.getElementById('toast');
    if (!t) return;
    t.textContent = msg;
    t.style.display = 'block';
    setTimeout(() => (t.style.display = 'none'), 3000);
  };

  const params = new URLSearchParams(window.location.search);
  if (params.has('created')) showToast('Buku berhasil ditambahkan');
  if (params.has('updated')) showToast('Buku berhasil diperbarui');
  if (params.has('deleted')) showToast('Buku berhasil dihapus');
});
