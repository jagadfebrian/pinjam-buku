@php($warnaStatus = ['tersedia' => 'success', 'dipinjam' => 'primary', 'tidak_tersedia' => 'secondary'])
@php($warnaKondisi = ['baik' => 'success', 'rusak' => 'warning', 'hilang' => 'danger'])
@if(($tampil ?? 'status') === 'status')
    <span class="pill pill-{{ $warnaStatus[$e->status] }}">{{ ucfirst(str_replace('_', ' ', $e->status)) }}</span>
@else
    <span class="pill pill-{{ $warnaKondisi[$e->kondisi] }}">{{ ucfirst($e->kondisi) }}</span>
@endif
