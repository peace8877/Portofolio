<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    // 1. WAJIB: Deklarasikan variabel publik agar wire:model bisa mengikat datanya
    public $email = '';
    public $password = '';

    // 2. PERBAIKAN: Hapus parameter (Request $request) karena Livewire tidak menggunakannya
    public function login()
    {
        // Jalankan validasi khas Livewire
        $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Proses autentikasi menggunakan properti publik $this->email dan $this->password
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            
            // Mengamankan session setelah berhasil login
            session()->regenerate();

            return redirect()->to('/admin');
        }

        // Jika gagal, gunakan session()->flash() karena Livewire bekerja via AJAX (tidak perlu back())
        session()->flash('error', 'Email atau kata sandi tidak sesuai.');
    }    
};
?>

<div class="container py-5" style="max-width: 500px;">
    <h2>Login</h2>
    
    @if(session()->has('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit.prevent="login">
        
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" wire:model="email" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" wire:model="password" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>