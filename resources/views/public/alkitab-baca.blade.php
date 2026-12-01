@extends('layout.body')
@section('konten')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <a href="{{ route('alkitab') }}" class="btn btn-sm btn-label-secondary"><i class="ti ti-arrow-left me-1"></i>Daftar Kitab</a>
  <div class="d-flex align-items-center gap-2">
    <select class="form-select form-select-sm" style="width:auto" aria-label="Pilih pasal" onchange="if(this.value){window.location=this.value}">
      @for ($n = 1; $n <= $jumlah; $n++)
        <option value="{{ route('alkitab.baca', ['kitab' => $kode, 'pasal' => $n]) }}" {{ $n === $pasal ? 'selected' : '' }}>Pasal {{ $n }}</option>
      @endfor
    </select>
    <button type="button" id="alk-kecil" class="btn btn-sm btn-label-secondary" title="Perkecil huruf">A&minus;</button>
    <button type="button" id="alk-besar" class="btn btn-sm btn-label-secondary" title="Perbesar huruf">A+</button>
  </div>
</div>

<div class="card mb-4">
  <div class="card-body p-4 p-lg-5">
    <div class="text-uppercase small text-muted mb-1" style="letter-spacing:.14em">{{ $versi['nama'] }}</div>
    <h3 class="mb-4">{{ $nama }} {{ $pasal }}</h3>

    <div id="alk-teks" style="font-size:1.1rem;line-height:1.95;max-width:46rem">
      @forelse ($ayat as $a)
        <p class="mb-2"><sup class="text-primary fw-semibold me-1">{{ $a->verse }}</sup>{{ $a->text }}</p>
      @empty
        <p class="text-muted mb-0">Teks pasal ini belum tersedia.</p>
      @endforelse
    </div>

    <div class="d-flex justify-content-between mt-5 pt-3 border-top gap-2">
      @if ($prev)
        <a href="{{ route('alkitab.baca', ['kitab' => $prev[0], 'pasal' => $prev[1]]) }}" class="btn btn-outline-primary"><i class="ti ti-chevron-left me-1"></i>{{ $prev[2] }}</a>
      @else
        <span></span>
      @endif
      @if ($next)
        <a href="{{ route('alkitab.baca', ['kitab' => $next[0], 'pasal' => $next[1]]) }}" class="btn btn-outline-primary">{{ $next[2] }}<i class="ti ti-chevron-right ms-1"></i></a>
      @endif
    </div>
  </div>
</div>

<p class="text-muted small mb-4">{{ $versi['hak_cipta'] }}</p>

<script>
  (function () {
    var el = document.getElementById('alk-teks');
    var ukuran = 1.1;
    function ubah(d) {
      ukuran = Math.min(1.8, Math.max(0.9, ukuran + d));
      el.style.fontSize = ukuran + 'rem';
    }
    document.getElementById('alk-kecil').addEventListener('click', function () { ubah(-0.1); });
    document.getElementById('alk-besar').addEventListener('click', function () { ubah(0.1); });
  })();
</script>

@endsection