@props(['jadwal' => [], 'labelClass' => '', 'nilaiClass' => ''])

@php
    // Hari berurutan (Senin sampai Minggu) yang jamnya sama digabung jadi satu baris:
    // tujuh hari sama -> "Setiap hari", beberapa hari berurutan -> "Senin–Jumat", satu hari -> namanya.
    // Data tetap dari pengaturan toko; tampilan saja yang diringkas.
    $namaHari = ['monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu', 'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu'];
    $kelompok = [];

    foreach ($namaHari as $kunci => $nama) {
        $j = ($jadwal ?? [])[$kunci] ?? null;
        $nilai = $j && ($j['is_open'] ?? false)
            ? str_replace(':', '.', $j['open']).'–'.str_replace(':', '.', $j['close']).' WIB'
            : 'Tutup';
        $akhir = array_key_last($kelompok);

        if ($akhir !== null && $kelompok[$akhir]['nilai'] === $nilai) {
            $kelompok[$akhir]['sampai'] = $nama;
            $kelompok[$akhir]['jumlah']++;
        } else {
            $kelompok[] = ['dari' => $nama, 'sampai' => $nama, 'jumlah' => 1, 'nilai' => $nilai];
        }
    }
@endphp

<dl {{ $attributes }}>
    @foreach ($kelompok as $k)
        <div class="flex items-baseline justify-between gap-4">
            <dt class="{{ $labelClass }}">{{ $k['jumlah'] === 7 ? 'Setiap hari' : ($k['jumlah'] === 1 ? $k['dari'] : $k['dari'].'–'.$k['sampai']) }}</dt>
            <dd class="{{ $nilaiClass }}">{{ $k['nilai'] }}</dd>
        </div>
    @endforeach
</dl>
