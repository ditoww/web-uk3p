@extends('layout.body')
@section('konten')

@php
  $linkAman = $p->link && \Illuminate\Support\Str::startsWith($p->link, ['https://', 'http://']);
  $adaInfo = $p->prodi || $p->fakultas || $p->detail || $linkAman;
@endphp

<a href="{{ route('profil') }}#pengurus" class="btn btn-sm btn-label-secondary mb-4"><i class="ti ti-arrow-left me-1"></i>Kembali ke Struktur Pengurus</a>

<div class="card mb-4">
  <div class="card-body p-4 p-lg-5">
    <div class="d-flex flex-column flex-md-row align-items-center gap-4">
      @if ($p->image)
        <img src="{{ asset($p->image) }}" alt="{{ $p->title }}" class="rounded-circle shadow-sm flex-shrink-0" style="width:150px;height:150px;object-fit:cover">
      @else
        <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-label-primary flex-shrink-0" style="width:150px;height:150px;font-size:3.6rem;font-weight:600">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($p->title, 0, 1)) }}</span>
      @endif

      <div class="text-center text-md-start">
        <div class="text-uppercase small text-muted mb-1" style="letter-spacing:.14em">{{ $p->body ?: 'Pengurus' }}</div>
        <h3 class="mb-2">{{ $p->title }}</h3>
        @if ($p->subtitle)
          <span class="badge bg-label-primary px-3 py-2 mb-3" style="font-size:.9rem;text-transform:none">{{ $p->subtitle }}</span>
        @endif
        @if ($linkAman)
          <div class="mt-2">
            <a href="{{ $p->link }}" target="_blank" rel="noopener noreferrer nofollow" class="btn btn-outline-primary btn-sm"><i class="ti ti-brand-instagram me-1"></i>Buka Instagram</a>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-5">
    <div class="card h-100"><div class="card-body">
      <h5 class="mb-3">Informasi</h5>
      <dl class="row mb-0">
        <dt class="col-5 text-muted fw-normal">Divisi</dt>
        <dd class="col-7 fw-semibold">{{ $p->body ?: '-' }}</dd>
        <dt class="col-5 text-muted fw-normal">Jabatan</dt>
        <dd class="col-7 fw-semibold">{{ $p->subtitle ?: '-' }}</dd>
        @if ($p->prodi)
          <dt class="col-5 text-muted fw-normal">Program Studi</dt>
          <dd class="col-7 fw-semibold">{{ $p->prodi }}</dd>
        @endif
        @if ($p->fakultas)
          <dt class="col-5 text-muted fw-normal">Fakultas</dt>
          <dd class="col-7 fw-semibold">{{ $p->fakultas }}</dd>
        @endif
      </dl>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="card h-100"><div class="card-body">
      <h5 class="mb-3">Profil Singkat</h5>
      @if ($p->detail)
        <div style="line-height:1.85;overflow-wrap:anywhere">{!! \App\Support\Teks::tautan($p->detail) !!}</div>
      @else
        <p class="text-muted mb-0">Profil lengkap akan segera ditambahkan.</p>
      @endif
    </div></div>
  </div>
</div>

@if ($lain->count())
  <div class="card">
    <div class="card-header"><h6 class="mb-0">Anggota {{ $p->body ?: 'Pengurus' }} lainnya</h6></div>
    <div class="card-body">
      <div class="row g-3">
        @foreach ($lain as $m)
          <div class="col-lg-4 col-md-6">
            <a href="{{ route('pengurus.detail', $m->id) }}" class="d-flex align-items-center text-decoration-none text-body">
              @if ($m->image)
                <img src="{{ asset($m->image) }}" alt="{{ $m->title }}" class="rounded-circle flex-shrink-0" style="width:40px;height:40px;object-fit:cover">
              @else
                <div class="avatar avatar-sm flex-shrink-0"><span class="avatar-initial rounded-circle bg-label-primary">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($m->title, 0, 1)) }}</span></div>
              @endif
              <div class="ms-3" style="min-width:0">
                <div class="fw-semibold">{{ $m->title }}</div>
                <div class="small text-muted">{{ $m->subtitle }}</div>
              </div>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </div>
@endif

@endsection