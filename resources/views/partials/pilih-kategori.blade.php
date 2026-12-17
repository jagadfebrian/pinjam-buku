{{-- Dropdown filter kategori (bisa pilih lebih dari satu) --}}
<select name="kategori[]" multiple data-ts data-placeholder="Semua kategori" data-cari="Cari kategori...">
    @foreach($kategori as $k)
        <option value="{{ $k->id }}" @selected(in_array((string) $k->id, array_map('strval', (array) request('kategori')), true))>{{ $k->label }}</option>
    @endforeach
</select>
