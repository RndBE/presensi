<x-app-layout>
<section class="section py-5 text-center d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <img src="{{ asset('assets/images/errors/403.png') }}" alt="403 Forbidden"
                    class="img-fluid mx-auto d-block mb-4"
                    style="max-width: 100%; height: auto; width: clamp(250px, 80%, 450px);">
                <h2 class="fw-bold mb-3">Akses Ditolak</h2>
                <p class="text-muted mb-4 px-3">
                    Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.
                </p>
            </div>
        </div>
    </div>
</section>
</x-app-layout>
