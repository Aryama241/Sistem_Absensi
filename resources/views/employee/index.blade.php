@extends('layouts.app')

@section('extra-css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<style>
    .content {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        min-height: 100vh;
        padding: 20px 0;
    }
    .jumbotron {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 15px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        position: relative;
        overflow: hidden;
    }
    .jumbotron::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="%23ffffff" opacity="0.1"/><circle cx="80" cy="30" r="1.5" fill="%23ffffff" opacity="0.1"/><circle cx="50" cy="70" r="2.5" fill="%23ffffff" opacity="0.1"/></svg>');
        pointer-events: none;
    }
    .display-4 {
        color: #1976d2;
        font-weight: 700;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .lead {
        color: #424242;
        font-weight: 500;
    }
    .jumbotron p:last-child {
        color: #616161;
        font-size: 1.1rem;
    }
    .medical-icon {
        position: absolute;
        top: 20px;
        right: 20px;
        opacity: 0.1;
        font-size: 4rem;
        color: #1976d2;
    }
</style>
@endsection

@section('content')

<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Dashboard</h1>
            </div>
            <!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="#">Halaman Utama</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Dashboard
                    </li>
                </ol>
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
      <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-md-8">
          <div class="jumbotron animate__animated animate__fadeInDown">
            <i class="fas fa-stethoscope medical-icon"></i>
            <h1 class="display-4 text-primary animate__animated animate__bounceIn">Selamat Datang di Panel Karyawan Website Absensi Rumah Sakit Setio Husodo</h1>
            <p class="lead animate__animated animate__fadeIn animate__delay-1s">Solusi Absensi Digital</p>
            <hr class="my-4">
            <p class="animate__animated animate__fadeIn animate__delay-2s">Silahkan Mulai Absensi,
              @if ($employee->sex == 'Male')
                Abang {{ $employee->first_name.' '.$employee->last_name }}
              @else
                Kakak {{ $employee->first_name.' '.$employee->last_name }}
              @endif
            </p>
          </div>
        </div>
      </div>

      <!-- Additional Cards Section -->
      <div class="row mt-4">
        <div class="col-md-4 d-flex">
          <div class="card animate__animated animate__fadeInUp animate__delay-3s h-100 w-100">
            <div class="card-body text-center d-flex flex-column justify-content-center">
              <i class="fas fa-calendar-check fa-3x text-success"></i>
              <h5 class="card-title mt-3">Absensi Hari Ini</h5>
              @if($todayAttendance)
                <p class="card-text">Status: {{ $todayAttendance->registered ?: 'Belum Absen' }}</p>
                <p class="card-text">Waktu: {{ $todayAttendance->created_at->format('H:i') }}</p>
              @else
                <p class="card-text">Belum ada absensi hari ini.</p>
              @endif
            </div>
          </div>
        </div>
        <div class="col-md-4 d-flex">
          <div class="card animate__animated animate__fadeInUp animate__delay-4s h-100 w-100">
            <div class="card-body text-center d-flex flex-column justify-content-center">
              <i class="fas fa-calendar-times fa-3x text-warning"></i>
              <h5 class="card-title mt-3">Cuti Pending</h5>
              <p class="card-text">{{ $pendingLeaves }} permintaan cuti menunggu approval.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 d-flex">
          <div class="card animate__animated animate__fadeInUp animate__delay-5s h-100 w-100">
            <div class="card-body text-center d-flex flex-column justify-content-center">
              <i class="fas fa-history fa-3x text-info"></i>
              <h5 class="card-title mt-3">Absensi Terbaru</h5>
              @if($recentAttendances->count() > 0)
                <p class="card-text">Terakhir: {{ $recentAttendances->first()->created_at->format('d M Y') }}</p>
              @else
                <p class="card-text">Belum ada absensi.</p>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- /.content -->

<!-- /.content-wrapper -->

@endsection
