@extends('layouts.app')

@section('title', 'Dashboard')
@section('active-page', 'dashboard')
@section('sidebar-profile-link', 'false')

@push('styles')
@vite('resources/css/dashboard.css')
@endpush

@push('page-scripts')
@vite('resources/js/dashboard.js')
@endpush

@section('content')
<div class="page-heading">
  <div>
    <h1 class="page-title">Dashboard</h1>
  </div>
  <div class="heading-date" aria-label="Tanggal hari ini">
    <i class="bi bi-calendar3" aria-hidden="true"></i>
    <span id="currentDate"></span>
  </div>
</div>


<section class="row g-4 dashboard-stats" aria-label="Statistik ringkas">
  <div class="col-12 col-md-6 col-lg-4">
    <article class="dashboard-card attendance-card h-100">
      <div class="stat-card-top">
        <div class="stat-icon" aria-hidden="true"><i class="bi bi-calendar2-check"></i></div>
        <span class="attendance-period">Periode berjalan</span>
      </div>
      <p class="stat-label">Tingkat Kehadiran</p>
      <div class="stat-card-main">
        <p class="stat-value" id="attendanceValue" data-value="92.4">92,4%</p>
      </div>
      <p class="attendance-caption">Rata-rata kehadiran mahasiswa</p>
      <div class="attendance-chart">
        <canvas id="attendanceChart" role="img" aria-label="Grafik batang tingkat kehadiran per bulan"
          data-labels='["Sep","Okt","Nov","Des","Jan","Feb"]'
          data-values='[86, 91, 88, 95, 92, 94]'></canvas>
      </div>
    </article>
  </div>
  <div class="col-12 col-md-6 col-lg-4">
    <article class="dashboard-card stat-card stat-card--courses h-100">
      <div class="stat-card-top">
        <div class="stat-icon" aria-hidden="true"><i class="bi bi-book"></i></div>
        <i class="bi bi-three-dots stat-context" aria-hidden="true"></i>
      </div>
      <div>
        <p class="stat-label">Mata Kuliah</p>
        <div class="stat-card-main">
          <p class="stat-value">4</p><span class="stat-unit">mata kuliah</span>
        </div>
      </div>
      <p class="stat-footnote"><i class="bi bi-journal-check" aria-hidden="true"></i>Terdaftar pada semester ini</p>
    </article>
  </div>
  <div class="col-12 col-md-6 col-lg-4">
    <article class="dashboard-card stat-card stat-card--students h-100">
      <div class="stat-card-top">
        <div class="stat-icon" aria-hidden="true"><i class="bi bi-mortarboard"></i></div>
        <i class="bi bi-three-dots stat-context" aria-hidden="true"></i>
      </div>
      <div>
        <p class="stat-label">Mahasiswa Aktif</p>
        <div class="stat-card-main">
          <p class="stat-value">304</p><span class="stat-unit">mahasiswa</span>
        </div>
      </div>
      <p class="stat-footnote"><i class="bi bi-people" aria-hidden="true"></i>Peserta aktif terdaftar</p>
    </article>
  </div>
</section>
@endsection