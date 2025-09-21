@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Klaim Lembur</h1>
                </div>
                <!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('employee.index') }}">Dashboard Karyawan</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Klaim Lembur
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
            <div class="row">
                <div class="col-md-4 mx-auto">
                    <!-- general form elements -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">
                                Klaim Lembur
                            </h3>
                        </div>
                        @include('messages.alerts')
                        <form
                        action="{{ route('employee.expenses.store', $employee->id) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        >
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="">Judul Tugas</label>
                                    <input type="text" name="reason" value="{{ old('reason') }}" class="form-control">
                                    @error('reason')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">Deskripsi</label>
                                    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                                    @error('description')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="alert alert-info">
                                    <strong>Informasi Hari Ini:</strong><br>
                                    Tanggal: {{ date('d F Y') }}<br>
                                    @if($has_attendance_today && $jam_absen_out)
                                        Jam Keluar: {{ $jam_absen_out }}<br>
                                        Total Lembur: {{ $jumlah_jam_lembur }} Jam<br>
                                        Upah Lembur: Rp {{ number_format($overtime_cost, 0, ',', '.') }} per Jam
                                    @else
                                        <span class="text-danger">Belum ada absensi hari ini atau belum absen keluar</span>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="">Estimasi Total Upah Lembur</label>
                                    @if($has_attendance_today && $upah_lembur > 0)
                                    <input disabled type="text" name="amount2" value="Rp {{ number_format($upah_lembur, 0, ',', '.') }}" class="form-control">
                                    <input type="hidden" name="amount" value="{{ $upah_lembur }}">
                                    @elseif($has_attendance_today && $upah_lembur == 0)
                                    <input disabled type="text" name="amount2" value="Tidak ada lembur yang dapat diklaim (waktu keluar sebelum jam lembur)" class="form-control">
                                    <input type="hidden" name="amount" value="0">
                                    @else
                                    <input disabled type="text" name="amount2" value="Belum ada absensi hari ini" class="form-control">
                                    <input type="hidden" name="amount" value="0">
                                    @endif
                                    @error('amount')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">Bukti Absensi</label>
                                    <input type="file" name="receipt" class="form-control-file">
                                    @error('receipt')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-primary" type="submit">Ajukan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->

@endsection

@section('extra-js')

<script>

</script>
@endsection
