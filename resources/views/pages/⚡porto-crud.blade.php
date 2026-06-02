<?php

use Livewire\Component;
use App\Models\porto;   
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads; // Menghubungkan trait agar upload file bekerja

    public $id_porto;
    public $title = '';
    public $description = null;
    public $image = null;
    public $oldImage = null;
    public $isEdit = false;

    public function getporto()
    {
        return \App\Models\porto::latest()->get();
    }       

    public function resetForm(): void
    {
        $this->id_porto = null;
        $this->title = '';
        $this->description = null;
        $this->image = null;
        $this->oldImage = null;
        $this->isEdit = false;

        $this->resetValidation();
    }

    
    public function saveORupdate()
    {
        if ($this->isEdit) {
            $this->update();
        } else {
            $this->save();
        }
    }

    public function save(): void
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('porto-images', 'public');
        }

        \App\Models\porto::create([
            'title' => $this->title,
            'description' => $this->description,
            'image' => $imagePath,
        ]);

        session()->flash('success', 'Data portofolio berhasil disimpan!');
        $this->resetForm();
    }

    public function edit($id): void
    {
        $porto = \App\Models\porto::findOrFail($id);
        $this->id_porto = $porto->id;
        $this->title = $porto->title;
        $this->description = $porto->description;
        $this->oldImage = $porto->image;
        $this->isEdit = true;
    }

    // FIX 3: Menghapus file lama dari server jika user mengganti gambar saat update
    public function update(): void
    {
        $porto = \App\Models\porto::findOrFail($this->id_porto);

        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $this->oldImage;

        if ($this->image) {
            if ($this->oldImage && Storage::disk('public')->exists($this->oldImage)) {
                Storage::disk('public')->delete($this->oldImage);
            }
            $imagePath = $this->image->store('porto-images', 'public');
        }

        $porto->update([
            'title' => $this->title,
            'description' => $this->description,
            'image' => $imagePath,
        ]);

        session()->flash('success', 'Data portofolio berhasil diperbarui!');
        $this->resetForm();
    }

    // FIX 4: Menambahkan feedback session flash setelah menghapus data
    public function delete($id): void
    {
        $porto = \App\Models\porto::findOrFail($id);

        if ($porto->image && Storage::disk('public')->exists($porto->image)) {
            Storage::disk('public')->delete($porto->image);
        }

        $porto->delete();
        session()->flash('success', 'Data portofolio berhasil dihapus!');
    }

    public function with(): array
    {
        return [
            'portofolios' => $this->getporto()
        ];
    }
};

?>

<div class="container py-4 text-black">
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">{{ $isEdit ? 'Edit Portofolio' : 'Tambah Portofolio' }}</h5>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="saveORupdate">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Project</label>
                            <input type="text" wire:model="title" class="form-control" placeholder="Contoh: Aplikasi Kasir">
                            @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea wire:model="description" class="form-control" rows="4" placeholder="Jelaskan mengenai project ini..."></textarea>
                            @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Gambar Project</label>
                            <input type="file" wire:model="image" class="form-control">
                            @error('image') <span class="text-danger small">{{ $message }}</span> @enderror

                            @if ($image)
                                <div class="mt-2">
                                    <small class="text-muted d-block">Preview Gambar Baru:</small>
                                    <img src="{{ $image->temporaryUrl() }}" class="img-thumbnail mt-1" style="max-height: 150px; object-fit: cover;">
                                </div>
                            @elseif($isEdit && $oldImage)
                                <div class="mt-2">
                                    <small class="text-muted d-block">Gambar Saat Ini:</small>
                                    <img src="{{ asset('storage/' . $oldImage) }}" class="img-thumbnail mt-1" style="max-height: 150px; object-fit: cover;">
                                </div>
                            @endif
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                {{ $isEdit ? 'Perbarui Portofolio' : 'Simpan Portofolio' }}
                            </button>
                            @if($isEdit)
                                <button type="button" wire:click="resetForm" class="btn btn-secondary">
                                    Batal
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">Daftar Portofolio</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 120px;">Gambar</th>
                                    <th>Judul Project</th>
                                    <th>Deskripsi</th>
                                    <th style="width: 140px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($portofolios as $porto)
                                    <tr>
                                        <td>
                                            @if($porto->image)
                                                <img src="{{ asset('storage/' . $porto->image) }}" class="rounded" style="width: 100px; height: 60px; object-fit: cover;">
                                            @else
                                                <span class="badge bg-secondary text-wrap">No Image</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">{{ $porto->title }}</td>
                                        <td>
                                            <small class="text-muted d-inline-block text-truncate" style="max-width: 250px;">
                                                {{ $porto->description }}
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <button wire:click="edit({{ $porto->id }})" class="btn btn-warning btn-sm">
                                                Edit
                                            </button>
                                            <button wire:click="delete({{ $porto->id }})" wire:confirm="Yakin ingin menghapus portofolio ini?" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Belum ada data portofolio.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>