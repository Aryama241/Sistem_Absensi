@extends('layouts.app')

@section('extra-css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<style>
    .content-wrapper {
        background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%);
        min-height: 100vh;
        padding: 20px 0;
    }
    .info-box {
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    .info-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }
    .card {
        border-radius: 15px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border: 1px solid rgba(255,255,255,0.2);
        background: #ffffffcc;
        backdrop-filter: blur(10px);
    }
    .card-header {
        background: #1976d2;
        color: white;
        font-weight: 700;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }
    .card-title {
        font-size: 1.3rem;
    }
    .btn-primary {
        background-color: #1976d2;
        border-color: #1976d2;
    }
    .btn-primary:hover {
        background-color: #1565c0;
        border-color: #1565c0;
    }
    .btn-info {
        background-color: #0288d1;
        border-color: #0288d1;
    }
    .btn-info:hover {
        background-color: #0277bd;
        border-color: #0277bd;
    }
    .btn-success {
        background-color: #388e3c;
        border-color: #388e3c;
    }
    .btn-success:hover {
        background-color: #2e7d32;
        border-color: #2e7d32;
    }
    .btn-warning {
        background-color: #fbc02d;
        border-color: #fbc02d;
        color: #212121;
    }
    .btn-warning:hover {
        background-color: #f9a825;
        border-color: #f9a825;
        color: #212121;
    }
</style>
@endsection

@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark"></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box animate__animated animate__fadeInUp">
                        <span class="info-box-icon bg-info elevation-1">
                            <i class="fas fa-users"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Karyawan</span>
                            <span class="info-box-number">{{ $totalEmployees }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3 animate__animated animate__fadeInUp animate__delay-1s">
                        <span class="info-box-icon bg-danger elevation-1">
                            <i class="fas fa-building"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Departemen</span>
                            <span class="info-box-number">{{ $totalDepartments }}</span>
                        </div>
                    </div>
                </div>

                <div class="clearfix hidden-md-up"></div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3 animate__animated animate__fadeInUp animate__delay-2s">
                        <span class="info-box-icon bg-success elevation-1">
                            <i class="fas fa-calendar-check"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Absensi Hari Ini</span>
                            <span class="info-box-number">{{ $todayAttendance }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3 animate__animated animate__fadeInUp animate__delay-3s">
                        <span class="info-box-icon bg-warning elevation-1">
                            <i class="fas fa-file-alt"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Cuti Pending</span>
                            <span class="info-box-number">{{ $pendingLeaves }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main row -->
            <div class="row">
                <!-- Left col -->
                <div class="col-md-8">
                    <!-- TABLE: LATEST ORDERS -->
                    <div class="card animate__animated animate__fadeInLeft animate__delay-4s">
                        <div class="card-header border-transparent">
                            <h3 class="card-title">Aktivitas Absensi Terbaru</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table m-0">
                                    <thead>
                                        <tr>
                                            <th>Nama Karyawan</th>
                                            <th>Status</th>
                                            <th>Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentActivities as $activity)
                                        <tr>
                                            <td>
                                                @if($activity->employee)
                                                    {{ $activity->employee->first_name }} {{ $activity->employee->last_name }}
                                                @else
                                                    <span class="text-muted">Karyawan tidak ditemukan</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-success">Hadir</span>
                                            </td>
                                            <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.table-responsive -->
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer clearfix">
                            <a href="{{ route('admin.employees.attendance') }}" class="btn btn-sm btn-secondary float-right">Lihat Semua</a>
                        </div>
                        <!-- /.card-footer -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->

                <div class="col-md-4">
                    <!-- Info Box -->
                    <div class="card animate__animated animate__fadeInRight animate__delay-5s">
                        <div class="card-header">
                            <h3 class="card-title">Statistik Absensi</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="attendanceChart" width="400" height="300"></canvas>
                        </div>
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            <!-- /.row -->

            <!-- Quick Actions Row -->
            <div class="row">
                <div class="col-12">
                    <div class="card animate__animated animate__bounceIn animate__delay-6s">
                        <div class="card-header">
                            <h3 class="card-title">Aksi Cepat</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <a href="{{ route('admin.employees.create') }}" class="btn btn-block btn-primary">
                                        <i class="fas fa-user-plus mr-2"></i>Tambah Karyawan
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="{{ route('admin.employees.index') }}" class="btn btn-block btn-info">
                                        <i class="fas fa-users mr-2"></i>Daftar Karyawan
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('admin.employees.attendance') }}" class="btn btn-block btn-success">
                                        <i class="fas fa-calendar-alt mr-2"></i>Absensi
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('admin.employees.attendance') }}" class="btn btn-block btn-warning">
                                        <i class="fas fa-file-alt mr-2"></i>Cuti
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row -->
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
    </section>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Attendance Chart
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    const attendanceChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($dates),
            datasets: [{
                label: 'Jumlah Absensi',
                data: @json($attendanceData),
                backgroundColor: [
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 206, 86, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(153, 102, 255, 0.8)',
                    'rgba(255, 159, 64, 0.8)',
                    'rgba(199, 199, 199, 0.8)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(199, 199, 199, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection
