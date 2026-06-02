<?php

use Livewire\Component;
use App\Models\Skill;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;
    public $id_skill;
    public $title_skill = '';
    public $icon_skill = null;
    public $oldIcon = null;
    public $isEdit = false;

    public function getskill()
    {
        return \App\Models\skill::latest()->get();
    }

    public function resetForm(): void
    {
        $this->id_skill = null;
        $this->title_skill = '';
        $this->icon_skill = null;
        $this->oldIcon = null;
        $this->isEdit = false;

        $this->resetValidation();
    }

    public function saveOrUpdate(): void
    {
        if ($this->isEdit) {
            $this->update();
        } else {
            $this->save();
        }
    }
    public function save(): void
    {

    //validasi data skill yang akan disimpan harus sesuai dengan database
        $this->validate([
            'title_skill' => 'required|string|max:255',
            'icon_skill' => 'nullable|image|max:2048',
        ]);
    //menyimpan data baru ke database dengan menggunakan model skill
        \App\Models\skill::create([
            'title' => $this->title_skill,
            'icon' => $this->icon_skill ? $this->icon_skill->store('skill-icons', 'public') : null,
        ]);

        $imagePath = $this->icon_skill->store('skill-icons', 'public');
        
        \App\Models\Skill::create([
            'title' => $this->title_skill,
            'icon' => $imagePath,
        ]);

        session()->flash('success', 'Data skill berhasil disimpan!');
        $this->resetForm();
    }
//mengeluarkan data skill dari database dan ditampilkan ke form edit
    public function edit($id): void
    {
        $skill = \App\Models\skill::findOrFail($id);
        $this->id_skill = $skill->id;
        $this->title_skill = $skill->title;
        $this->oldIcon = $skill->icon;
        $this->isEdit = true;
    }

    public function update(): void
    {
       $skill = \App\Models\skill::findOrFail($this->id_skill);

        $this->validate([
            'title_skill' => ['required', 'string', 'max:255'],
            'icon_skill' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = $skill->icon;

        if ($this->icon_skill) {
            if ($skill->icon) {
                Storage::disk('public')->delete($skill->icon);
            }

            $imagePath = $this->icon_skill->store('skill-icons', 'public');
        }

        $skill->update([
            'title' => $this->title_skill,
            'icon' => $imagePath,
        ]);

        session()->flash('success', 'Data skill berhasil diperbarui.');

        $this->resetForm();
    }

    public function delete($id): void
    {
        $skill = \App\Models\skill::findOrFail($id);

        if ($skill->icon) {
            Storage::disk('public')->delete($skill->icon);
        }

        $skill->delete();

        session()->flash('success', 'Data skill berhasil dihapus.');
    }

        public function with(): array
    {
        return [
            'skills' => $this->getskill()
        ];
    }

};
?>

<div class="container py-5">
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            ✨ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header {{ $isEdit ? 'bg-warning text-dark' : 'bg-dark text-white' }} fw-bold py-3">
                    {{ $isEdit ? '✏️ Edit Skill Anda' : '➕ Tambah Skill Baru' }}
                </div>
                <div class="card-body p-4">
                    <form wire:submit.prevent="saveOrUpdate">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Skill</label>
                            <input type="text" class="form-control @error('title_skill') is-invalid @enderror" 
                                   wire:model="title_skill" placeholder="Contoh: Laravel, Vue.js, PHP">
                            @error('title_skill') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Ikon Skill (Gambar)</label>
                            <input type="file" class="form-control @error('icon_skill') is-invalid @enderror" 
                                   wire:model="icon_skill">
                            
                            <div wire:loading wire:target="icon_skill" class="text-muted small mt-1">
                                ⏳ Mengunggah gambar, mohon tunggu...
                            </div>
                            
                            @error('icon_skill') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror

                            @if ($icon_skill)
                                <div class="mt-3 p-2 border rounded bg-light d-inline-block text-center">
                                    <small class="text-muted d-block mb-1">Preview Ikon Baru:</small>
                                    <img src="{{ $icon_skill->temporaryUrl() }}" class="img-thumbnail" style="max-height: 80px; object-fit: contain;">
                                </div>
                            @elseif($isEdit && $oldIcon)
                                <div class="mt-3 p-2 border rounded bg-light d-inline-block text-center">
                                    <small class="text-muted d-block mb-1">Ikon Saat Ini:</small>
                                    <img src="{{ asset('storage/' . $oldIcon) }}" class="img-thumbnail" style="max-height: 80px; object-fit: contain;">
                                </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            @if($isEdit)
                                <button type="button" wire:click="resetForm" class="btn btn-secondary fw-bold">
                                    ❌ Batal
                                </button>
                            @endif
                            <button type="submit" class="btn btn-primary fw-bold" wire:loading.attr="disabled">
                                💾 {{ $isEdit ? 'Update Skill' : 'Simpan Skill' }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white fw-bold py-3">
                    📋 Daftar Skill
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase fs-7 tracking-wider">
                            <tr>
                                <th class="text-center" style="width: 100px;">Ikon</th>
                                <th>Nama Skill</th>
                                <th class="text-center" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($this->getskill() as $skill)
                                <tr>
                                    <td class="text-center">
                                        @if($skill->icon)
                                            <img src="{{ asset('storage/' . $skill->icon) }}" class="img-thumbnail bg-light" style="width: 45px; height: 45px; object-fit: contain;">
                                        @else
                                            <span class="badge bg-light text-secondary border">No Icon</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold text-dark">
                                        {{ $skill->title }}
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button wire:click="edit({{ $skill->id }})" class="btn btn-outline-warning fw-bold text-dark">
                                                ✏️ Edit
                                            </button>
                                            <button wire:click="delete({{ $skill->id }})" wire:confirm="Yakin ingin menghapus skill ini?" class="btn btn-outline-danger fw-bold">
                                                🗑️ Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        <div class="fs-5 mb-1">📭</div>
                                        Belum ada data skill yang ditambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>