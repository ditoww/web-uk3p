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
  $srcBuka = $petaQuery !== '' ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($petaQuery) : null;

  $srcSv = null;
  if ($koor) {
      $kunci = config('konten.maps_key');
      $srcSv = $kunci
          ? 'https://www.google.com/maps/embed/v1/streetview?key=' . rawurlencode($kunci) . '&location=' . $koor . '&fov=90'
          : 'https://maps.google.com/maps?layer=c&cbll=' . $koor . '&cbp=12,0,0,0,0&output=svembed';
  }
@endphp

<h4 class="mb-4">Kontak</h4>

<div class="card mb-4"><div class="card-body">
  <h5>Sekretariat</h5>
  <p class="text-muted">{!! $alamat !== '' ? \App\Support\Teks::tautan($alamat) : 'Alamat akan segera ditambahkan.' !!}</p>

  @if ($srcBuka)
    <a href="{{ $srcBuka }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm mb-2"><i class="ti ti-map-pin me-1"></i>Buka di Google Maps</a>
  @endif

  <h5 class="mt-4">Media Sosial dan Kontak</h5>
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

@if ($srcPeta)
<div class="row g-4">
  <div class="{{ $srcSv ? 'col-lg-6' : 'col-12' }}">
    <div class="card h-100">
      <div class="card-header"><h5 class="mb-0"><i class="ti ti-map-2 me-2 text-primary"></i>Peta Lokasi</h5></div>
      <div class="card-body p-0">
        <iframe src="{{ $srcPeta }}" title="Peta lokasi sekretariat UKKKP UNESA" width="100%" height="360" style="border:0;display:block" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>
  @if ($srcSv)
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header"><h5 class="mb-0"><i class="ti ti-street-view me-2 text-primary"></i>Street View</h5></div>
      <div class="card-body p-0">
        <iframe src="{{ $srcSv }}" title="Street View sekretariat UKKKP UNESA" width="100%" height="360" style="border:0;display:block" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>
  @endif
</div>
@endif

@endsection