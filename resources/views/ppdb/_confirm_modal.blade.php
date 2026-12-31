{{-- Modal Konfirmasi Aksi PPDB (Bootstrap 4 / SB Admin 2) --}}
<div class="modal fade" id="modalKonfirmasiPpdb" tabindex="-1" role="dialog" aria-labelledby="modalKonfirmasiPpdbTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document" style="max-width: 420px;">
        <div class="modal-content border-0 shadow" style="border-radius: 14px; overflow: hidden;">
            <div class="modal-body text-center px-4 pt-4 pb-3">
                <div id="ppdbConfirmIconWrap" class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 60px; height: 60px; background: #fee2e2; color: #dc2626;">
                    <i id="ppdbConfirmIcon" class="fas fa-exclamation-triangle fa-lg" aria-hidden="true"></i>
                </div>
                <h5 class="font-weight-bold text-gray-900 mb-2" id="modalKonfirmasiPpdbTitle">Konfirmasi</h5>
                <p class="text-muted small mb-0" id="ppdbConfirmMessage">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
                <div id="ppdbConfirmDetail" class="small font-weight-bold text-dark mt-2 px-3 py-2 rounded d-none" style="background: #f8fafc; border: 1px solid #e2e8f0;"></div>
            </div>
            <div class="modal-footer bg-white border-top px-4 py-3 d-flex justify-content-between" style="border-color: #f1f5f9 !important; gap: 8px;">
                <button type="button" class="btn btn-light border flex-fill font-weight-bold" data-dismiss="modal">
                    Batal
                </button>
                <button type="button" class="btn btn-danger flex-fill font-weight-bold shadow-sm" id="ppdbConfirmSubmitBtn">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var targetForm = null;
        var $modal = $('#modalKonfirmasiPpdb');
        var $iconWrap = $('#ppdbConfirmIconWrap');
        var $icon = $('#ppdbConfirmIcon');
        var $title = $('#modalKonfirmasiPpdbTitle');
        var $message = $('#ppdbConfirmMessage');
        var $detail = $('#ppdbConfirmDetail');
        var $submitBtn = $('#ppdbConfirmSubmitBtn');

        var variants = {
            terima: {
                bg: '#dcfce7',
                color: '#15803d',
                icon: 'fas fa-check-circle fa-lg',
                btnClass: 'btn btn-success flex-fill font-weight-bold shadow-sm'
            },
            tolak: {
                bg: '#fef3c7',
                color: '#b45309',
                icon: 'fas fa-times-circle fa-lg',
                btnClass: 'btn btn-warning text-dark flex-fill font-weight-bold shadow-sm'
            },
            hapus: {
                bg: '#fee2e2',
                color: '#dc2626',
                icon: 'fas fa-trash-alt fa-lg',
                btnClass: 'btn btn-danger flex-fill font-weight-bold shadow-sm'
            }
        };

        $(document).on('click', '.btn-ppdb-confirm', function (e) {
            e.preventDefault();
            var btn = $(this);
            targetForm = btn.closest('form')[0];

            var type = btn.data('confirm-type') || 'hapus';
            var v = variants[type] || variants.hapus;

            $iconWrap.css({ background: v.bg, color: v.color });
            $icon.attr('class', v.icon);
            $title.text(btn.data('confirm-title') || 'Konfirmasi');
            $message.text(btn.data('confirm-message') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?');
            $submitBtn.attr('class', v.btnClass).text(btn.data('confirm-btn') || 'Ya, Lanjutkan');

            var detailText = btn.data('confirm-detail') || '';
            var kelasSelectId = btn.data('kelas-select');
            if (kelasSelectId) {
                var sel = document.getElementById(kelasSelectId);
                if (sel && sel.options[sel.selectedIndex]) {
                    detailText = (detailText ? detailText + ' • ' : '') + 'Kelas: ' + sel.options[sel.selectedIndex].text;
                }
            }

            if (detailText) {
                $detail.text(detailText).removeClass('d-none');
            } else {
                $detail.text('').addClass('d-none');
            }

            $modal.modal('show');
        });

        $submitBtn.on('click', function () {
            if (targetForm) {
                $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');
                targetForm.submit();
            }
        });

        $modal.on('hidden.bs.modal', function () {
            targetForm = null;
            $submitBtn.prop('disabled', false);
        });
    });
</script>
@endpush
