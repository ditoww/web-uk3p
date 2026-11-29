@extends('layout.body')
@section('konten')

@php
  $q = trim((string) ($alamatPeta ?? ''));

  // Koordinat divalidasi ketat sebelum dipakai di alamat peta
  $koor = null;
  if (preg_match('/^\s*(-?\d{1,3}(?:\.\d+)?)\s*,\s*(-?\d{1,3}(?:\.\d+)?)\s*$/', (string) ($koordinat ?? ''), $mm)) {
      if (abs((float) $mm[1]) <= 90 && abs((float) $mm[2]) <= 180) {
          $koor = number_format((float) $mm[1], 7, '.', '') . ',' . number_format((float) $mm[2], 7, '.', '');
      }
  }

  // Titik dari tautan Google Maps itu tepat; titik dari tulisan alamat hanya perkiraan
  $petaQuery = ($koor && ($tepat ?? false)) ? $koor : $q;
  $srcPeta = $petaQuery !== '' ? 'https://maps.google.com/maps?q=' . rawurlencode($petaQuery) . '&z=17&hl=id&output=embed' : null;

  $srcSv = null;
  if ($koor) {
      $kunci = config('konten.maps_key');
      $srcSv = $kunci
          ? 'https://www.google.com/maps/embed/v1/streetview?key=' . rawurlencode($kunci) . '&location=' . $koor . '&fov=90'
          : 'https://maps.google.com/maps?layer=c&cbll=' . $koor . '&cbp=12,0,0,0,0&output=svembed';
  }

  // Teks alamat untuk ditampilkan: tautan dibuang, baris baru dipertahankan
  $teksAlamat = (string) $alamat;
  $teksAlamat = preg_replace('~https?://\S+~i', '', $teksAlamat) ?? $teksAlamat;
  $teksAlamat = preg_replace('/[ \t]*(?:\r?\n)+[ \t]*/', "\n", $teksAlamat) ?? $teksAlamat;
  $teksAlamat = trim($teksAlamat);
@endphp

<h4 class="mb-4">Kontak</h4>

<div class="card mb-4"><div class="card-body">
  <h5>Sekretariat</h5>
  <p class="text-muted mb-4">{!! $teksAlamat !== '' ? nl2br(e($teksAlamat)) : 'Alamat akan segera ditambahkan.' !!}</p>

  @if ($srcPeta)
  <div class="row g-4">
    <div class="{{ $srcSv ? 'col-lg-6' : 'col-12' }}">
      <h6 class="mb-2"><i class="ti ti-map-2 me-2 text-primary"></i>Peta Lokasi</h6>
      <div class="rounded overflow-hidden border">
        <iframe src="{{ $srcPeta }}" title="Peta lokasi sekretariat UKKKP UNESA" width="100%" height="360" style="border:0;display:block" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
    @if ($srcSv)
    <div class="col-lg-6">
      <h6 class="mb-2"><i class="ti ti-street-view me-2 text-primary"></i>Street View</h6>
      <div class="rounded overflow-hidden border">
        <iframe src="{{ $srcSv }}" title="Street View sekretariat UKKKP UNESA" width="100%" height="360" style="border:0;display:block" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
    @endif
  </div>
  @endif
</div></div>

<div class="card"><div class="card-body">
  <h5>Media Sosial dan Kontak</h5>
  @forelse ($kontak as $k)
    <div class="d-flex align-items-center mb-2">
      <i class="ti {{ $k->icon ?: 'ti-world' }} ti-md me-2 text-primary"></i>
      <div>
        <span class="fw-semibold">{{ $k->title }}</span>@if ($k->link || $k->subtitle):@endif
        @if ($k->link)
          <a href="{{ $k->link }}" target="_blank" rel="noopener noreferrer">{{ $k->subtitle ?: $k->link }}</a>
        @else
          {{ $k->subtitle }}
        @endif
      </div>
    </div>
  @empty
    <p class="text-muted mb-0">Kontak akan segera ditambahkan.</p>
  @endforelse
</div></div>

@endsection