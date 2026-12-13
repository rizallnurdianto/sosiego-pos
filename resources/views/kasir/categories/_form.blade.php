{{-- Isian form, dipakai halaman tambah dan ubah. $submit = tulisan tombol simpan. --}}
<div class="sg-panel mb-4">
    <div class="sg-panel-head"><h2>Informasi kategori</h2></div>
    <div class="sg-panel-body">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label" for="name">Nama kategori</label>
                {{-- required dan maxlength = validasi di browser; validasi utama tetap di controller --}}
                <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" placeholder="Contoh: Dessert" maxlength="50" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Tidak boleh sama dengan kategori lain.</div>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="sort">Urutan tampil</label>
                <input class="form-control @error('sort') is-invalid @enderror" type="number" id="sort" name="sort" value="{{ old('sort', $category->sort) }}" min="1" max="1000" required>
                @error('sort')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Kalau nomornya sudah dipakai, kategori lain bergeser.</div>
            </div>
            <div class="col-12">
                <label class="form-label" for="note">Catatan <span class="text-muted-sg fw-normal">(boleh kosong)</span></label>
                <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="3" maxlength="150" placeholder="Contoh: Menu manis penutup">{{ old('note', $category->note) }}</textarea>
                @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="sg-order-foot d-flex justify-content-end gap-2 rounded-bottom">
        <a href="{{ route('kasir.categories.index') }}" class="btn btn-light">Batal</a>
        <button class="btn btn-primary px-4">{{ $submit }}</button>
    </div>
</div>
