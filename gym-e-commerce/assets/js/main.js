// Flash auto-dismiss
setTimeout(() => { const f = document.getElementById('flashMsg'); if (f) f.remove(); }, 4000);

// Coach search
function filterCoaches(q) {
  document.querySelectorAll('.coach-card').forEach(c => {
    const name = c.dataset.name || '';
    c.style.display = name.toLowerCase().includes(q.toLowerCase()) ? '' : 'none';
  });
}

// Schedule filters
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const filter = btn.dataset.filter;
    document.querySelectorAll('.sched-card').forEach(card => {
      card.style.display = (!filter || filter === 'all' || card.dataset.day === filter) ? '' : 'none';
    });
  });
});

// Modal helpers
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(m => {
  m.addEventListener('click', e => { if (e.target === m) m.classList.remove('open'); });
});

// Admin search
const adminSearch = document.getElementById('adminSearch');
if (adminSearch) {
  adminSearch.addEventListener('input', () => {
    const q = adminSearch.value.toLowerCase();
    document.querySelectorAll('.admin-table tbody tr').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
}

// Admin tab switching
document.querySelectorAll('.admin-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    const target = tab.dataset.tab;
    document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    document.querySelectorAll('.admin-panel').forEach(p => {
      p.style.display = p.id === 'panel-' + target ? '' : 'none';
    });
  });
});
