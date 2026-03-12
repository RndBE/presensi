<x-app-layout>
<section class="section py-5 text-center d-flex align-items-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <img src="{{ asset('assets/images/errors/500.png') }}" alt="500 Server Error"
                    class="img-fluid mx-auto d-block mb-4"
                    style="max-width: 100%; height: auto; width: clamp(250px, 80%, 450px);">
                <h2 class="fw-bold mb-3">Terjadi Kesalahan di Server</h2>
                <p class="text-muted mb-4 px-3">
                    Kami sedang memperbaikinya. Silakan coba lagi nanti atau hubungi administrator.
                </p>
            </div>
        </div>
    </div>
</section>
</x-app-layout>
