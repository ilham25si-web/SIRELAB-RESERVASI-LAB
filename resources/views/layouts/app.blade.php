<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') · SIRELAB PCR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.navbar')

    <main class="container py-4">
        <x-alert />
        @yield('isi')
    </main>

    <footer class="text-center text-muted small py-4 no-print">© {{ date('Y') }} SIRELAB · Politeknik Caltex Riau</footer>

    {{-- Kotak konfirmasi bersama, dipakai oleh form yang punya atribut data-konfirmasi --}}
    <div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size:3rem"></i>
                    <h5 class="fw-bold mt-2">Konfirmasi</h5>
                    <p class="text-muted mb-4" id="pesanKonfirmasi"></p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger" id="tombolYa">Ya, lanjutkan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cegat form yang punya data-konfirmasi, tampilkan modal, kirim hanya jika dijawab "Ya"
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form.dataset.konfirmasi) return;
            e.preventDefault();

            document.getElementById('pesanKonfirmasi').textContent = form.dataset.konfirmasi;
            const ya = document.getElementById('tombolYa');
            ya.textContent = form.dataset.tombol || 'Ya, lanjutkan';

            const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalKonfirmasi'));
            ya.onclick = function () { modal.hide(); form.submit(); };
            modal.show();
        });
    </script>
</body>
</html>