<!-- Global Center Blurred Popup Modal (Pengganti native confirm & alert browser) -->
<div id="pnjGlobalModal"
     class="hidden fixed inset-0 z-[100] bg-slate-900/45 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-200"
     role="dialog" aria-modal="true" aria-labelledby="pnjModalTitle">
  <div id="pnjGlobalModalCard"
       class="bg-white rounded-3xl max-w-md w-full p-6 border border-[#F0E2D6] shadow-2xl space-y-5 transform transition-all duration-200 scale-95 opacity-0">
    <div class="flex items-start gap-3.5">
      <div id="pnjModalIconWrap"
           class="w-11 h-11 rounded-2xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
        <i id="pnjModalIcon" data-lucide="help-circle" class="w-5 h-5"></i>
      </div>
      <div class="flex-1 min-w-0">
        <h3 id="pnjModalTitle" class="text-base font-extrabold text-slate-900">Konfirmasi Tindakan</h3>
        <p id="pnjModalMessage" class="text-xs text-slate-600 mt-1.5 leading-relaxed"></p>
      </div>
    </div>

    <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
      <button type="button" id="pnjModalCancelBtn"
              class="px-4 py-2.5 rounded-xl bg-[#FAF4EE] hover:bg-[#F2E4D7] border border-[#E7D4C5] text-slate-700 text-xs font-bold transition">
        Batal
      </button>
      <button type="button" id="pnjModalConfirmBtn"
              class="px-5 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold shadow-xs transition">
        Ya, Lanjutkan
      </button>
    </div>
  </div>
</div>

<script>
(function () {
  const modal = document.getElementById('pnjGlobalModal');
  const card = document.getElementById('pnjGlobalModalCard');
  const titleEl = document.getElementById('pnjModalTitle');
  const msgEl = document.getElementById('pnjModalMessage');
  const cancelBtn = document.getElementById('pnjModalCancelBtn');
  const confirmBtn = document.getElementById('pnjModalConfirmBtn');
  const iconWrap = document.getElementById('pnjModalIconWrap');

  let onConfirmCallback = null;

  function openModal({ title, message, isConfirm, isDanger, onConfirm }) {
    titleEl.textContent = title || (isConfirm ? 'Konfirmasi Tindakan' : 'Informasi');
    msgEl.textContent = message || '';
    onConfirmCallback = onConfirm || null;

    cancelBtn.classList.toggle('hidden', !isConfirm);
    confirmBtn.textContent = isConfirm ? 'Ya, Lanjutkan' : 'OK, Mengerti';

    if (isDanger) {
      iconWrap.className = 'w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0';
      confirmBtn.className = 'px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-xs transition';
    } else {
      iconWrap.className = 'w-11 h-11 rounded-2xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0';
      confirmBtn.className = 'px-5 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold shadow-xs transition';
    }

    modal.classList.remove('hidden');
    requestAnimationFrame(() => {
      card.classList.remove('scale-95', 'opacity-0');
      card.classList.add('scale-100', 'opacity-100');
    });
    if (window.lucide) lucide.createIcons();
    confirmBtn.focus();
  }

  function closeModal() {
    card.classList.remove('scale-100', 'opacity-100');
    card.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
      modal.classList.add('hidden');
      onConfirmCallback = null;
    }, 150);
  }

  cancelBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
  });
  confirmBtn.addEventListener('click', () => {
    const cb = onConfirmCallback;
    closeModal();
    if (typeof cb === 'function') cb();
  });

  // Konversi otomatis semua <form onsubmit="return confirm('...')"> menjadi modal blur
  function upgradeConfirmForms() {
    document.querySelectorAll('form[onsubmit]').forEach((form) => {
      const raw = form.getAttribute('onsubmit') || '';
      const match = raw.match(/return\s+confirm\(\s*(['"])([\s\S]*?)\1\s*\)\s*;?/);
      if (match) {
        form.dataset.confirm = match[2];
        form.removeAttribute('onsubmit');
      }
    });
  }

  document.addEventListener('DOMContentLoaded', upgradeConfirmForms);
  if (document.readyState !== 'loading') upgradeConfirmForms();

  document.addEventListener('submit', function (e) {
    const form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    const msg = form.dataset.confirm;
    if (!msg) return;

    e.preventDefault();
    const lower = msg.toLowerCase();
    const isDanger = lower.includes('hapus') || lower.includes('tolak') || lower.includes('menolak');

    openModal({
      title: 'Konfirmasi Tindakan',
      message: msg,
      isConfirm: true,
      isDanger,
      onConfirm: () => HTMLFormElement.prototype.submit.call(form),
    });
  }, true);

  // Override native window.alert agar juga memakai popup modal blur di tengah
  window.alert = function (message) {
    openModal({
      title: 'Informasi Sistem',
      message: String(message ?? ''),
      isConfirm: false,
      isDanger: false,
    });
  };
})();
</script>
