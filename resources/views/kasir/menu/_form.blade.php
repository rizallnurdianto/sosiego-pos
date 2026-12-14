
@php
    $groups = array_values(old('groups', $groups));
    $emptyOption = ['id' => null, 'name' => '', 'price_delta' => 0, 'available' => true];
    $groups = array_merge($groups, array_fill(0, 2, ['id' => null, 'name' => '', 'type' => 'single', 'required' => false, 'options' => []]));
    $available = session()->hasOldInput() ? old('is_available') : $item->is_available;
@endphp

<div class="sg-panel mb-4">
    <div class="sg-panel-head"><h2>Informasi menu</h2></div>
    <div class="sg-panel-body">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label" for="name">Nama menu</label>
                <input class="form-control" id="name" name="name" value="{{ old('name', $item->name) }}" maxlength="120" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="base_price">Harga</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input class="form-control tabular" type="number" id="base_price" name="base_price" min="0" value="{{ old('base_price', $item->base_price) }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="category_id">Kategori</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('category_id', $item->category_id) === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="description">Keterangan <span class="text-muted-sg fw-normal">(opsional)</span></label>
                <input class="form-control" id="description" name="description" value="{{ old('description', $item->description) }}" maxlength="200" placeholder="Contoh: Cold">
            </div>
            <div class="col-md-8">
                <label class="form-label" for="photo">Foto <span class="text-muted-sg fw-normal">(opsional)</span></label>
                <div class="d-flex gap-3 align-items-start">
                    @if($item->image_url)<img class="sg-thumb" src="{{ $item->image_url }}" alt="Foto {{ $item->name }}">@endif
                    <div class="flex-grow-1">
                        <input class="form-control" type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB. Kosongkan kalau foto tidak diganti.</div>
                        @if($item->image)
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" id="remove_photo" name="remove_photo" value="1" @checked(old('remove_photo'))>
                                <label class="form-check-label small" for="remove_photo">Hapus foto</label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <div class="form-check form-switch mt-md-4">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_available" name="is_available" value="1" @checked($available)>
                    <label class="form-check-label" for="is_available">Tersedia untuk dipesan</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="sg-panel mb-4">
    <div class="sg-panel-head"><h2>Varian <span class="text-muted-sg fw-normal">(opsional)</span></h2></div>
    <div class="sg-panel-body">
        <p class="small mb-2">Varian adalah hal yang bisa dipilih pembeli, misalnya penyajian atau tambahan. Lewati bagian ini kalau menunya tidak punya pilihan.</p>
        <div class="border rounded p-3 mb-3 small text-muted-sg">
            <strong class="text-body">Contoh:</strong> varian <em>Penyajian</em> berisi <em>Hot</em> (tambah Rp 0) dan <em>Cold</em> (tambah Rp 1.000).
            Kalau harga menunya Rp 10.000, pembeli yang memilih Cold membayar Rp 11.000.
        </div>

        @php $newNumber = 0; @endphp
        @foreach($groups as $g => $group)
            @php
                $filled = array_values($group['options'] ?? []);
                $options = array_merge($filled, array_fill(0, 3, $emptyOption));
                $isNewGroup = empty($group['id']) && $group['name'] === '' && $filled === [];
                if ($isNewGroup) { $newNumber++; }
            @endphp

            {{-- form varian kosong disembunyikan sampai diklik --}}
            @if($isNewGroup)
                <details class="mb-3">
                    <summary class="btn btn-light btn-sm">+ Tambah varian{{ $newNumber > 1 ? ' lain' : '' }}</summary>
            @endif

            <fieldset class="border rounded p-3 {{ $isNewGroup ? 'mt-2' : 'mb-3' }}">
                <legend class="float-none w-auto fs-6 fw-semibold px-1 mb-0">{{ $group['name'] !== '' ? $group['name'] : 'Varian baru' }}</legend>
                @if(! empty($group['id']))<input type="hidden" name="groups[{{ $g }}][id]" value="{{ $group['id'] }}">@endif

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold" for="group-name-{{ $g }}">Nama varian</label>
                        <input class="form-control form-control-sm" id="group-name-{{ $g }}" name="groups[{{ $g }}][name]" value="{{ $group['name'] }}" maxlength="60" placeholder="Contoh: Penyajian">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold" for="group-type-{{ $g }}">Pembeli boleh memilih</label>
                        <select class="form-select form-select-sm" id="group-type-{{ $g }}" name="groups[{{ $g }}][type]">
                            <option value="single" @selected(($group['type'] ?? 'single') === 'single')>Satu saja</option>
                            <option value="multi" @selected(($group['type'] ?? '') === 'multi')>Boleh lebih dari satu</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="req-{{ $g }}" name="groups[{{ $g }}][required]" value="1" @checked(! empty($group['required']))>
                            <label class="form-check-label small" for="req-{{ $g }}">Pembeli harus memilih sebelum memesan</label>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm sg-table align-middle mb-2">
                        <thead><tr><th>Pilihan</th><th style="width:30%">Tambah harga (Rp)</th><th style="width:15%">Tersedia</th></tr></thead>
                        <tbody>
                            @foreach($options as $o => $option)
                                <tr>
                                    <td>
                                        @if(! empty($option['id']))<input type="hidden" name="groups[{{ $g }}][options][{{ $o }}][id]" value="{{ $option['id'] }}">@endif
                                        <input class="form-control form-control-sm" name="groups[{{ $g }}][options][{{ $o }}][name]" value="{{ $option['name'] }}" maxlength="80" placeholder="{{ $option['name'] === '' ? 'Tambah pilihan' : '' }}" aria-label="Nama pilihan">
                                    </td>
                                    <td><input class="form-control form-control-sm tabular" type="number" name="groups[{{ $g }}][options][{{ $o }}][price_delta]" value="{{ $option['price_delta'] ?? 0 }}" aria-label="Tambah harga"></td>
                                    <td>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" name="groups[{{ $g }}][options][{{ $o }}][available]" value="1" @checked(! empty($option['available'])) aria-label="Pilihan tersedia">
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="small text-muted-sg mb-0">Baris yang kosong diabaikan. Butuh baris lagi? Simpan dulu, lalu buka menu ini kembali.</p>

                @if(! empty($group['id']))
                    <div class="form-check mt-3 mb-0">
                        <input class="form-check-input" type="checkbox" id="rm-{{ $g }}" name="groups[{{ $g }}][remove]" value="1">
                        <label class="form-check-label small text-danger" for="rm-{{ $g }}">Hapus varian ini saat disimpan</label>
                    </div>
                @endif
            </fieldset>

            @if($isNewGroup)
                </details>
            @endif
        @endforeach
    </div>
</div>