{{-- FroShelf Styled Delete Confirmation Modal --}}
<div id="froshelf-delete-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="fs-delete-modal-title"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0F172A]/40 backdrop-blur-[2px] p-4">
    <div id="fs-delete-modal-panel"
         class="w-full max-w-md rounded-[20px] bg-white border border-[#E2E8F0] p-6 shadow-[0_20px_50px_-12px_rgba(15,23,42,0.2)] space-y-5">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <span class="w-11 h-11 rounded-[12px] bg-[#FFDAD6] text-[#BA1A1A] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">delete_forever</span>
                </span>
                <div class="space-y-1">
                    <h2 id="fs-delete-modal-title" class="text-[18px] leading-[24px] font-bold text-[#0F172A]">
                        Hapus Data?
                    </h2>
                    <p class="text-[13px] leading-[19px] text-[#475569]">
                        Tindakan ini tidak dapat dibatalkan. Data yang dipilih akan dihapus permanen.
                    </p>
                </div>
            </div>

            <button type="button"
                    data-close-fs-delete
                    aria-label="Tutup konfirmasi hapus"
                    class="w-8 h-8 rounded-[8px] flex items-center justify-center text-[#64748B] hover:text-[#0F172A] hover:bg-[#F1F5F9] transition-colors shrink-0">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
            </button>
        </div>

        <div class="rounded-[14px] border border-[#E2E8F0] bg-[#F7F8FC] px-4 py-3 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p id="fs-delete-modal-name" class="text-[14px] font-semibold text-[#0F172A] truncate">-</p>
                <p id="fs-delete-modal-meta" class="text-[12px] text-[#64748B] truncate">-</p>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-[#FFDAD6] text-[#93000A] text-[11px] font-semibold shrink-0">
                Akan Dihapus
            </span>
        </div>

        <form id="fs-delete-form" method="POST" action="" class="flex items-center justify-end gap-3 pt-1">
            @csrf
            @method('DELETE')
            <button type="button"
                    id="fs-delete-cancel"
                    data-close-fs-delete
                    class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[13px] font-semibold text-[#475569] transition-colors">
                Batal
            </button>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-[#BA1A1A] hover:bg-[#93000A] text-white text-[13px] font-semibold inline-flex items-center gap-1.5 transition-colors shadow-[0_6px_18px_-4px_rgba(186,26,26,0.28)]">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                <span>Ya, Hapus</span>
            </button>
        </form>
    </div>
</div>

<script>
(() => {
    const modal = document.getElementById('froshelf-delete-modal');
    const panel = document.getElementById('fs-delete-modal-panel');
    const form = document.getElementById('fs-delete-form');
    const titleEl = document.getElementById('fs-delete-modal-title');
    const nameEl = document.getElementById('fs-delete-modal-name');
    const metaEl = document.getElementById('fs-delete-modal-meta');
    const cancelBtn = document.getElementById('fs-delete-cancel');

    if (!modal || !form) return;

    const openModal = (url, title, name, meta) => {
        form.setAttribute('action', url);
        if (titleEl) titleEl.textContent = title || 'Hapus Data?';
        if (nameEl) nameEl.textContent = name || '-';
        if (metaEl) {
            metaEl.textContent = meta || '';
            metaEl.classList.toggle('hidden', !meta);
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        cancelBtn?.focus();
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    document.querySelectorAll('[data-delete-url]').forEach((btn) => {
        btn.addEventListener('click', () => {
            openModal(
                btn.getAttribute('data-delete-url'),
                btn.getAttribute('data-delete-title'),
                btn.getAttribute('data-delete-name'),
                btn.getAttribute('data-delete-meta')
            );
        });
    });

    modal.querySelectorAll('[data-close-fs-delete]').forEach((btn) => {
        btn.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', (e) => {
        if (panel && !panel.contains(e.target)) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });
})();
</script>
