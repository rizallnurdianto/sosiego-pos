{{--
    Form menu (tambah & ubah). Tanpa JavaScript: grup varian yang ada ditampilkan + 2 grup kosong,
    tiap grup punya baris opsi kosong tambahan. Baris yang tidak diisi diabaikan server.
--}}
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
                <label class="form-label" for="image">Alamat foto <span class="text-muted-sg fw-normal">(opsional)</span></label>
                <input class="form-control" id="image" name="image" value="{{ old('image', $item->image) }}" maxlength="255" placeholder="images/menu/americano.webp">
                <div class="form-text">Taruh file foto di folder public/images/menu.</div>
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
    <div class="sg-panel-head"><h2>Varian</h2></div>
    <div class="sg-panel-body">
        <p class="small text-muted-sg">
            Contoh: grup "Penyajian" (pilih satu, wajib) berisi Hot +0 dan Cold +1000.
            Isi baris kosong untuk menambah, kosongkan nama opsi untuk menghapusnya. Biarkan kosong bila menu tidak punya varian.
        </p>

        @foreach($groups as $g => $group)
            @php
                $options = array_merge(array_values($group['options'] ?? []), array_fill(0, 3, $emptyOption));
                $isNewGroup = empty($group['id']) && $group['name'] === '';
            @endphp
            <fieldset class="border rounded p-3 mb-3 {{ $isNewGroup ? 'bg-light' : '' }}">
                <legend class="float-none w-auto fs-6 fw-semibold px-1 mb-0">{{ $isNewGroup ? 'Grup baru' : $group['name'] }}</legend>
                @if(! empty($group['id']))<input type="hidden" name="groups[{{ $g }}][id]" value="{{ $group['id'] }}">@endif

                <div class="row g-2 align-items-center mb-3">
                    <div class="col-md-5">
                        <input class="form-control form-control-sm" name="groups[{{ $g }}][name]" value="{{ $group['name'] }}" maxlength="60" placeholder="Nama grup, mis. Penyajian" aria-label="Nama grup">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select form-select-sm" name="groups[{{ $g }}][type]" aria-label="Jenis pilihan">
                            <option value="single" @selected(($group['type'] ?? 'single') === 'single')>Pilih satu</option>
                            <option value="multi" @selected(($group['type'] ?? '') === 'multi')>Boleh lebih dari satu</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="req-{{ $g }}" name="groups[{{ $g }}][required]" value="1" @checked(! empty($group['required']))>
                            <label class="form-check-label small" for="req-{{ $g }}">Wajib</label>
                        </div>
                    </div>
                    @if(! empty($group['id']))
                        <div class="col-auto ms-auto">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" id="rm-{{ $g }}" name="groups[{{ $g }}][remove]" value="1">
                                <label class="form-check-label small text-danger" for="rm-{{ $g }}">Hapus grup</label>
                            </div>
                        </div>
                    @endif
                </div>

                <table class="table table-sm sg-table mb-0">
                    <thead><tr><th>Opsi</th><th style="width:30%">Tambahan harga</th><th style="width:15%">Tersedia</th></tr></thead>
                    <tbody>
                        @foreach($options as $o => $option)
                            <tr>
                                <td>
                                    @if(! empty($option['id']))<input type="hidden" name="groups[{{ $g }}][options][{{ $o }}][id]" value="{{ $option['id'] }}">@endif
                                    <input class="form-control form-control-sm" name="groups[{{ $g }}][options][{{ $o }}][name]" value="{{ $option['name'] }}" maxlength="80" placeholder="Opsi baru" aria-label="Nama opsi">
                                </td>
                                <td><input class="form-control form-control-sm tabular" type="number" name="groups[{{ $g }}][options][{{ $o }}][price_delta]" value="{{ $option['price_delta'] ?? 0 }}" aria-label="Tambahan harga"></td>
                                <td>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" role="switch" name="groups[{{ $g }}][options][{{ $o }}][available]" value="1" @checked(! empty($option['available'])) aria-label="Opsi tersedia">
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </fieldset>
        @endforeach
    </div>
</div>
