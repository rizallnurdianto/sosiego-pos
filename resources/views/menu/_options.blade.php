{{--
    Isian pilih varian, jumlah, dan catatan. Dipakai halaman detail menu (pembeli) dan POS kasir.
    Varian "pilih satu" memakai radio, "boleh banyak" memakai checkbox. Varian wajib diberi atribut required
    sehingga browser menolak bila belum dipilih (tanpa JavaScript); server tetap memeriksa ulang.
--}}
@php $oldOptions = array_map('intval', array_values((array) old('option_ids', []))); @endphp

@foreach($item->optionGroups as $group)
    <fieldset class="mb-4">
        <legend class="fs-6 fw-semibold mb-2 d-flex justify-content-between">
            {{ $group->name }}
            <span class="small fw-normal text-muted-sg">{{ $group->required ? 'Wajib, pilih 1' : ($group->type === 'multi' ? 'Opsional' : 'Opsional, pilih 1') }}</span>
        </legend>
        @foreach($group->options as $option)
            @php $single = $group->type === 'single'; @endphp
            <label class="sg-option">
                <input class="form-check-input"
                       type="{{ $single ? 'radio' : 'checkbox' }}"
                       name="option_ids[{{ $single ? 'g'.$group->id : '' }}]"
                       value="{{ $option->id }}"
                       @checked(in_array($option->id, $oldOptions, true))
                       @disabled(! $option->is_available)
                       @if($single && $group->required) required @endif>
                <span class="flex-grow-1">{{ $option->name }}</span>
                <span class="small text-muted-sg tabular">
                    @if(! $option->is_available) Habis
                    @elseif($option->price_delta > 0) +@rupiah($option->price_delta)
                    @endif
                </span>
            </label>
        @endforeach
    </fieldset>
@endforeach

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <label class="form-label" for="qty">Jumlah</label>
        <input class="form-control tabular" type="number" id="qty" name="qty" min="1" max="50" value="{{ old('qty', 1) }}" required>
    </div>
    <div class="col-sm-8">
        <label class="form-label" for="note">Catatan <span class="text-muted-sg fw-normal">(opsional)</span></label>
        <input class="form-control" id="note" name="note" maxlength="120" value="{{ old('note') }}" placeholder="Contoh: less sugar, es sedikit">
    </div>
</div>
