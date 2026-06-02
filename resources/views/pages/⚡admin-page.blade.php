<?php

use Livewire\Component;

new class extends Component
{
        public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }   
};
?>

<?php

new class extends Component
{
    // Kamu bisa menambahkan logika statistik database di sini nanti jika diperlukan
};
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
            <h2 class="fw-bold text-dark mb-0">👋 Selamat Datang Admin</h2>
            <p class="text-muted mb-0">Kelola konten portofolio website kamu dari sini.</p>
        </div>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger fw-bold shadow-sm">
                🚪 Logout
            </button>
        </form>
    </div>

    <div class="row g-4">
        
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0 transition-hover">
                <div class="card-body text-center p-4">
                    <div class="fs-1 mb-2">🏠</div>
                    <h5 class="card-title fw-bold">Home Component</h5>
                    <p class="card-text text-muted small">Ubah judul utama, deskripsi hero, dan gambar background portfolio.</p>
                    <a href="{{ route('homes.crud') }}" class="btn btn-dark btn-sm w-100 fw-bold mt-2">
                        Kelola Home
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0 transition-hover">
                <div class="card-body text-center p-4">
                    <div class="fs-1 mb-2">ℹ️</div>
                    <h5 class="card-title fw-bold">About Me</h5>
                    <p class="card-text text-muted small">Edit isi profil diri, deskripsi biodata, dan unggah foto profil terbaru.</p>
                    <a href="{{ route('abouts.crud') }}" class="btn btn-dark btn-sm w-100 fw-bold mt-2">
                        Kelola About
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0 transition-hover">
                <div class="card-body text-center p-4">
                    <div class="fs-1 mb-2">🛠️</div>
                    <h5 class="card-title fw-bold">Skills List</h5>
                    <p class="card-text text-muted small">Tambah keahlian barumu, upload ikon/logo teknologi, dan hapus data skill.</p>
                    <a href="{{ route('skills.crud') }}" class="btn btn-dark btn-sm w-100 fw-bold mt-2">
                        Kelola Skills
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0 transition-hover">
                <div class="card-body text-center p-4">
                    <div class="fs-1 mb-2">💼</div>
                    <h5 class="card-title fw-bold">Projects / Porto</h5>
                    <p class="card-text text-muted small">Pamerkan hasil karya proyek, unggah screenshot aplikasi, dan tambah deskripsi.</p>
                    <a href="{{ route('portos.crud') }}" class="btn btn-dark btn-sm w-100 fw-bold mt-2">
                        Kelola Porto
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Efek animasi kecil saat card menu admin di-hover */
    .transition-hover {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .transition-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
</style>