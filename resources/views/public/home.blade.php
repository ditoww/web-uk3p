@extends('layout.body')
@section('konten')

<style>
  .jadwal-item { border: 1px solid rgba(115,103,240,.2); border-radius: .75rem; overflow: hidden; }
  .jadwal-poster { background: rgba(115,103,240,.06); }
  .jadwal-poster img { max-height: 560px; object-fit: contain; }
  .jadwal-eyebrow { font-size: .72rem; letter-spacing: .16em; text-transform: uppercase; font-weight: 600; opacity: .7; }
  .jadwal-judul { font-weight: 700; line-height: 1.3; margin: .35rem 0 0; }
  .jadwal-garis { width: 56px; height: 3px; border: 0; border-radius: 2px; background: var(--bs-primary, #7367f0); opacity: 1; margin: 1rem 0 1.4rem; }
  .jadwal-baris { display: flex; align-items: flex-start; gap: .9rem; margin-bottom: 1.05rem; }
  .jadwal-ikon { flex: 0 0 42px; height: 42px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; background: rgba(115,103,240,.12); color: var(--bs-primary, #7367f0); font-size: 1.25rem; }
  .jadwal-label { font-size: .7rem; letter-spacing: .12em; text-transform: uppercase; opacity: .6; margin-bottom: .1rem; }
  .jadwal-nilai { font-weight: 600; font-size: 1.02rem; overflow-wrap: anywhere; }
  .jadwal-isi { line-height: 1.85; overflow-wrap: anywhere; opacity: .88; }
  .jadwal-details > summary { cursor: pointer; font-weight: 600; color: var(--bs-primary, #7367f0); list-style: none; display: inline-block; }
  .jadwal-details > summary::-webkit-details-marker { display: none; }
  .jadwal-details > summary::after { content: " \25BE"; }
  .jadwal-details[open] > summary::after { content: " \25B4"; }
  .jadwal-lewat { opacity: .72; }
</style>

<div class="card mb-4">
  <div class="card-body">
    <div class="d-flex flex-column flex-md-row align-items-center gap-4">
      <img src="{{ asset('img/logo-ukkkp.jpg') }}" alt="Logo UKKKP UNESA" width="110" height="110" class="rounded-circle border p-1 bg-white" style="object-fit:contain">
      <div class="text-center text-md-start">
        @auth
          <div class="text-muted small mb-1">Halo, {{ Auth::user()->name ?? Auth::user()->username }}</div>
        @endauth
        <h4 class="mb-2">{{ $judul }}</h4>
        <p class="mb-3">{!! \App\Support\Teks::tautan($intro) !!}</p>
        <a href="{{ route('kegiatan') }}" class="btn btn-primary me-2">Lihat Kegiatan</a>
        @guest
          <a href="{{ route('login') }}" class="btn btn-label-secondary">Masuk</a>
        @endguest
      </div>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  @foreach ($pilar as $p)
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="avatar mb-3"><span class="avatar-initial rounded bg-label-primary"><i class="ti {{ $p->icon ?: 'ti-star' }} ti-md"></i></span></div>
          <h5>{{ $p->title }}</h5>
          <p class="mb-0 text-muted">{!! \App\Support\Teks::tautan((string) $p->body) !!}</p>
        </div>
      </div>
    </div>
  @endforeach
</div>

<div class="card">
  <div class="card-body p-4">

    <div class="d-flex align-items-center mb-4">
      <div class="avatar me-3"><span class="avatar-initial rounded bg-label-primary"><i class="ti ti-calendar-event ti-md"></i></span></div>
      <div>
        <h5 class="mb-0">Jadwal Ibadah dan Persekutuan</h5>
        <small class="text-muted">Agenda terbaru UKKKP UNESA</small>
      </div>
    </div>

    @forelse ($jadwal as $j)
      @php
        $lewat = $j->event_date && $j->event_date->lt(now()->startOfDay());
        $judulJ = trim((string) $j->title);
        if ($judulJ !== '' && $judulJ === mb_strtoupper($judulJ)) {
            $judulJ = mb_convert_case(mb_strtolower($judulJ), MB_CASE_TITLE, 'UTF-8');
        }
        $waktu = $j->event_time ?: (! $j->event_date ? $j->subtitle : null);
        $panjang = mb_strlen((string) $j->body) > 280;
      @endphp

      <div class="jadwal-item mb-4 {{ $lewat ? 'jadwal-lewat' : '' }}">
        <div class="row g-0">

          @if ($j->image)
            <div class="col-lg-5">
              <a href="{{ asset($j->image) }}" target="_blank" rel="noopener" class="jadwal-poster d-flex align-items-center justify-content-center h-100 p-3" title="Klik untuk memperbesar poster">
                <img src="{{ asset($j->image) }}" alt="Poster {{ $judulJ }}" class="img-fluid rounded shadow-sm">
              </a>
            </div>
          @endif

          <div class="{{ $j->image ? 'col-lg-7' : 'col-12' }}">
            <div class="p-4 p-lg-5">

              <div class="jadwal-eyebrow">{{ $lewat ? 'Telah berlangsung' : 'Agenda mendatang' }}</div>
              <h4 class="jadwal-judul">{{ $judulJ }}</h4>
              <hr class="jadwal-garis">

              @if ($j->event_date)
                <div class="jadwal-baris">
                  <span class="jadwal-ikon"><i class="ti ti-calendar-event"></i></span>
                  <div>
                    <div class="jadwal-label">Tanggal</div>
                    <div class="jadwal-nilai">{{ \App\Support\Teks::tanggal($j->event_date) }}</div>
                  </div>
                </div>
              @endif

              @if ($waktu)
                <div class="jadwal-baris">
                  <span class="jadwal-ikon"><i class="ti ti-clock"></i></span>
                  <div>
                    <div class="jadwal-label">Waktu</div>
                    <div class="jadwal-nilai">{{ $waktu }}</div>
                  </div>
                </div>
              @endif

              @if ($j->location)
                <div class="jadwal-baris">
                  <span class="jadwal-ikon"><i class="ti ti-map-pin"></i></span>
                  <div>
                    <div class="jadwal-label">Tempat</div>
                    <div class="jadwal-nilai">{{ $j->location }}</div>
                  </div>
                </div>
              @endif

              @if ($j->link)
                <a href="{{ $j->link }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm mt-1">
                  <i class="ti ti-map-pin me-1"></i>Lihat lokasi di Google Maps
                </a>
              @endif

              @if ($j->body)
                <div class="mt-4 pt-3 border-top">
                  @if ($panjang)
                    <details class="jadwal-details">
                      <summary>Lihat detail acara</summary>
                      <div class="jadwal-isi mt-3">{!! \App\Support\Teks::tautan($j->body) !!}</div>
                    </details>
                  @else
                    <div class="jadwal-isi">{!! \App\Support\Teks::tautan($j->body) !!}</div>
                  @endif
                </div>
              @endif

            </div>
          </div>
        </div>
      </div>
    @empty
      <p class="text-muted mb-0">Jadwal akan segera diumumkan.</p>
    @endforelse

  </div>
</div>

@endsection