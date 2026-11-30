@extends('layout.body')
@section('konten')

<style>
  .pengurus-link { text-decoration: none; color: inherit; display: flex; align-items: center; padding: .4rem; margin: -.4rem; border-radius: .6rem; transition: background .15s; }
  .pengurus-link:hover { background: rgba(115,103,240,.08); }
  .pengurus-link:hover .pengurus-nama { color: var(--bs-primary, #7367f0); }
</style>

<h4 class="mb-4">Profil</h4>

<div class="card mb-4"><div class="card-body">
  <h5>Tentang UKKKP UNESA</h5>
  <p class="mb-0">{!! \App\Support\Teks::tautan($tentang) !!}</p>
</div></div>

<div class="row g-4 mb-4">
  <div class="col-md-4"><div class="card h-100"><div class="card-body">
    <h5>Sejarah</h5>
    <p class="text-muted mb-0">{!! $sejarah !== '' ? \App\Support\Teks::tautan($sejarah) : 'Informasi akan segera ditambahkan.' !!}</p>
  </div></div></div>
  <div class="col-md-4"><div class="card h-100"><div class="card-body">
    <h5>Visi</h5>
    <p class="text-muted mb-0">{!! $visi !== '' ? \App\Support\Teks::tautan($visi) : 'Informasi akan segera ditambahkan.' !!}</p>
  </div></div></div>
  <div class="col-md-4"><div class="card h-100"><div class="card-body">
    <h5>Misi</h5>
    <p class="text-muted mb-0">{!! $misi !== '' ? \App\Support\Teks::tautan($misi) : 'Informasi akan segera ditambahkan.' !!}</p>
  </div></div></div>
</div>

<h5 class="mb-1" id="pengurus">Struktur Pengurus</h5>
<p class="text-muted small mb-3">Klik nama atau foto untuk melihat profil lengkap.</p>

@forelse ($pengurus->groupBy('body') as $divisi => $anggota)
  <div class="card mb-4">
    <div class="card-header"><h6 class="mb-0">{{ $divisi !== '' ? $divisi : 'Pengurus' }}</h6></div>
    <div class="card-body">
      <div class="row g-3">
        @foreach ($anggota as $m)
          <div class="col-lg-4 col-md-6">
            <a href="{{ route('pengurus.detail', $m->id) }}" class="pengurus-link" title="Lihat profil {{ $m->title }}">
              @if ($m->image)
                <img src="{{ asset($m->image) }}" alt="{{ $m->title }}" class="rounded-circle flex-shrink-0" style="width:44px;height:44px;object-fit:cover">
              @else
                <div class="avatar flex-shrink-0"><span class="avatar-initial rounded-circle bg-label-primary">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($m->title, 0, 1)) }}</span></div>
              @endif
              <div class="ms-3" style="min-width:0">
                <div class="fw-semibold pengurus-nama">{{ $m->title }}</div>
                <div class="small text-muted">{{ $m->subtitle }}</div>
              </div>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </div>
@empty
  <div class="card"><div class="card-body text-muted">Struktur pengurus akan segera ditambahkan.</div></div>
@endforelse

@endsection