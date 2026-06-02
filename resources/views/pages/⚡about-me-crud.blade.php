<?php

use App\Models\aboutMe;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use \Livewire\WithFileUploads;
    
    public $id_about_me;
    public $title = '';
    public $description = null;
    public $image = null;
    public $oldImage = null;
    public $isEdit = false; 

    public function getHome()
    {
        $aboutMe = \App\Models\aboutMe::find(1);

        if ($aboutMe){
            $this->$id_about_me = $aboutMe->id;
            $this->title = $aboutMe->title;
            $this->description = $aboutMe->description;
            $this->oldImage = $aboutMe->image;
        }else{
            abort(404, 'Data profil beranda tidak ditemukan.');
        }
    }

    public function submit(){
        $this-> validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048', 
        ]);

        $aboutMe = aboutMe::find(1);

        if (!$aboutMe) {
            $aboutMe = new aboutMe();
            $aboutMe->id = 1; // Paksa ID-nya jadi 1
        }

        $aboutMe->update([
            'title' => $this->title,
            'description' => $this->description,
            'image' => $this->image ? $this->image->store('about-me-images', 'public') : $this->oldImage,
        ]);


        session()->flash('success', 'Data produk berhasil diperbarui!');
    }


};
?>

<div class="container py-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white fw-bold">
            ✏️ Edit Data Produk
        </div>
        <div class="card-body">

            <!-- Notifikasi Sukses -->
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form mengarah langsung ke fungsi submit() -->
            <form wire:submit.prevent="submit">
                
                <!-- Input Nama Produk -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" wire:model="title">
                    @error('title') 
                        <div class="invalid-feedback">{{ $message }}</div> 
                    @enderror
                </div>

                <!-- Input Harga Produk -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" wire:model="description"></textarea>
                    @error('description') 
                        <div class="invalid-feedback">{{ $message }}</div> 
                    @enderror
                </div>

                <!-- Input Gambar Produk -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Image</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" wire:model="image">
                    @error('image') 
                        <div class="invalid-feedback">{{ $message }}</div> 
                    @enderror
                </div>

                <!-- Tombol Simpan Tunggal -->
                <div class="text-end">
                    <button type="submit" class="btn btn-primary fw-bold">
                        💾 Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>