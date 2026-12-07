@props(['warna' => 'netral'])

{{-- Cap status: teks berbingkai ganda yang sedikit miring, seperti stempel di nota toko. Warna mengikuti arti status dan selalu disertai teks. --}}
<span {{ $attributes->class(['cap', 'cap-'.$warna]) }}>{{ $slot }}</span>
