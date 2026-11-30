@extends('layout.body')
@section('konten')

@php
  $versi = config('alkitab.versi');
  $pl = config('alkitab.pl');
  $pb = config('alkitab.pb');
  $semua = array_merge($pl, $pb);
  $link = fn ($usfm, $pasal) => 'https://www.bible.com/bible/' . $versi['id'] . '/' . $usfm . '.' . $pasal . '.' . $versi['kode'];
@endphp

<style>
  .alk-pasal { min-width: 2.4rem; }
  .alk-details > summary { cursor: pointer; list-style: none; font-weight: 600; padding: .55rem .8rem; border-radius: .5rem; display: flex; justify-content: space-between; align-items: center; }
  .alk-details > summary::-webkit-details-marker { display: none; }
  .alk-details > summary:hover { background: rgba(115,103,240,.08); }
  .alk-details[open] > summary { background: rgba(115,103,240,.12); color: var(--bs-primary, #7367f0); }
  .alk-details > summary::after { content: "\25BE"; opacity: .6; margin-left: .5rem; }
  .alk-details[open] > summary::after { content: "\25B4"; }
</style>

<div class="d-flex align-items-center mb-4">
  <div class="avatar me-3"><span class="avatar-initial rounded bg-label-primary"><i class="ti ti-book ti-md"></i></span></div>
  <div>
    <h4 class="mb-0">Alkitab</h4>
    <small class="text-muted">{{ $versi['nama'] }}</small>
  </div>
</div>

<div class="card mb-4">
  <div class="card-body">
    <h5 class="mb-3">Baca Sekarang</h5>
    <div class="row g-3 align-items-end">
      <div class="col-md-5">
        <label class="form-label" for="alk-kitab">Kitab</label>
        <select id="alk-kitab" class="form-select"></select>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label" for="alk-pasal">Pasal</label>
        <select id="alk-pasal" class="form-select"></select>
      </div>
      <div class="col-6 col-md-4">
        <button type="button" id="alk-baca" class="btn btn-primary w-100"><i class="ti ti-book me-1"></i>Baca</button>
      </div>
    </div>
    <p class="text-muted small mt-3 mb-0">Teks terbuka di tab baru pada bacaan resmi Alkitab Terjemahan Baru di Bible.com.</p>
  </div>
</div>

@foreach ([['Perjanjian Lama', $pl, 'ti-scroll'], ['Perjanjian Baru', $pb, 'ti-cross']] as [$judul, $daftar, $ikon])
  <div class="card mb-4">
    <div class="card-header d-flex align-items-center">
      <h5 class="mb-0">{{ $judul }}</h5>
      <span class="badge bg-label-primary ms-2">{{ count($daftar) }} kitab</span>
    </div>
    <div class="card-body">
      <div class="row g-2">
        @foreach ($daftar as $k)
          <div class="col-md-6 col-xl-4">
            <details class="alk-details border rounded">
              <summary>
                <span>{{ $k[0] }}</span>
                <small class="text-muted fw-normal ms-auto">{{ $k[2] }} pasal</small>
              </summary>
              <div class="d-flex flex-wrap gap-2 p-3">
                @for ($n = 1; $n <= $k[2]; $n++)
                  <a href="{{ $link($k[1], $n) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary alk-pasal" title="{{ $k[0] }} {{ $n }}">{{ $n }}</a>
                @endfor
              </div>
            </details>
          </div>
        @endforeach
      </div>
    </div>
  </div>
@endforeach

<p class="text-muted small mb-4">{{ $versi['nama'] }} &copy; Lembaga Alkitab Indonesia (LAI). Teks dibuka melalui Bible.com (YouVersion) dan tidak disalin ke website ini.</p>

<script>
  (function () {
    var kitab = @json($semua);
    var versi = @json($versi);
    var selK = document.getElementById('alk-kitab');
    var selP = document.getElementById('alk-pasal');

    kitab.forEach(function (k, i) {
      var o = document.createElement('option');
      o.value = i;
      o.textContent = k[0];
      selK.appendChild(o);
    });

    function isiPasal() {
      var jumlah = kitab[selK.value][2];
      selP.innerHTML = '';
      for (var n = 1; n <= jumlah; n++) {
        var o = document.createElement('option');
        o.value = n;
        o.textContent = n;
        selP.appendChild(o);
      }
    }
    selK.addEventListener('change', isiPasal);
    isiPasal();

    document.getElementById('alk-baca').addEventListener('click', function () {
      var k = kitab[selK.value];
      var url = 'https://www.bible.com/bible/' + versi.id + '/' + k[1] + '.' + selP.value + '.' + versi.kode;
      window.open(url, '_blank', 'noopener');
    });
  })();
</script>

@endsection