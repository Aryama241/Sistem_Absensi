@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Daftar Absensi</h1>
                </div>
                <!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('employee.index') }}">Dashboard Karyawan</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Daftar Absensi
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
                <div class="col-md-3 mx-auto">
                    <div class="card">
                        <div class="card-header">
                                <h5 class="text-center text-primary" style="text-align: center !important">Cari Absensi dengan rentang tanggal</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8 mx-auto text-center">
                                    <form action="{{ route('employee.attendance.index') }}" method="POST">
                                        @csrf
                                        <fieldset>
                                            <div class="form-group">
                                                <label for="">Rentang Tanggal</label>
                                                <input type="text" name="date_range" placeholder="Start Date" class="form-control text-center"
                                                id="date_range"
                                                >
                                                @error('date_range')
                                                <div class="ml-2 text-danger">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                        </fieldset>

                                            <input type="submit" name="" class="btn btn-primary" value="Submit">
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg mx-auto">
                    <div class="card card-primary">
                        <div class="card-header">
                            <div class="card-title text-center">
                                Absensi
                                @if ($filter)
                                    dari rentang
                                @endif
                            </div>

                        </div>
                        <div class="card-body">
                            @if ($attendances->count())
                            <table class="table table-bordered table-hover" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Waktu Absensi</th>
                                        <th>Lokasi Absensi</th>
                                        <th>Map Masuk</th>
                                        <th>Waktu Selesai</th>
                                        <th>Lokasi Selesai</th>
                                        <th>Map Keluar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($attendances as $index => $attendance)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        @if ($attendance->registered == 'tepat waktu')
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('d-m-Y') }}</td>
                                        <td><h5 class="text-center"><span class="badge badge-pill badge-success">Tepat Waktu</span> </h5></td>
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('H:i:s') }}</td>
                                        <td>{{ $attendance->entry_location }}</td>
                                        <td>
                                            @if($attendance->entry_latitude && $attendance->entry_longitude)
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#mapModalEntry{{ $attendance->id }}">
                                                <i class="fas fa-map-marker-alt"></i> Lihat Map
                                            </button>
                                            @else
                                            <span class="text-muted">Tidak ada data lokasi</span>
                                            @endif
                                        </td>
                                        <td>{{ $attendance->exit_location ? Carbon\Carbon::parse($attendance->updated_at)->format('H:i:s') : '-' }}</td>
                                        <td>{{ $attendance->exit_location ?: '-' }}</td>
                                        <td>
                                            @if($attendance->exit_latitude && $attendance->exit_longitude)
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#mapModalExit{{ $attendance->id }}">
                                                <i class="fas fa-map-marker-alt"></i> Lihat Map
                                            </button>
                                            @else
                                            <span class="text-muted">Tidak ada data lokasi</span>
                                            @endif
                                        </td>
                                        @elseif ($attendance->registered == 'terlambat')
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('d-m-Y') }}</td>
                                        <td><h5 class="text-center"><span class="badge badge-pill badge-warning">Terlambat</span> </h5></td>
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('H:i:s') }}</td>
                                        <td>{{ $attendance->entry_location }}</td>
                                        <td>
                                            @if($attendance->entry_latitude && $attendance->entry_longitude)
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#mapModalEntry{{ $attendance->id }}">
                                                <i class="fas fa-map-marker-alt"></i> Lihat Map
                                            </button>
                                            @else
                                            <span class="text-muted">Tidak ada data lokasi</span>
                                            @endif
                                        </td>
                                        <td>{{ $attendance->exit_location ? Carbon\Carbon::parse($attendance->updated_at)->format('H:i:s') : '-' }}</td>
                                        <td>{{ $attendance->exit_location ?: '-' }}</td>
                                        <td>
                                            @if($attendance->exit_latitude && $attendance->exit_longitude)
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#mapModalExit{{ $attendance->id }}">
                                                <i class="fas fa-map-marker-alt"></i> Lihat Map
                                            </button>
                                            @else
                                            <span class="text-muted">Tidak ada data lokasi</span>
                                            @endif
                                        </td>
                                        @elseif ($attendance->registered == 'ya')
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('d-m-Y') }}</td>
                                        <td><h5 class="text-center"><span class="badge badge-pill badge-success">Hadir</span> </h5></td>
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('H:i:s') }}</td>
                                        <td>{{ $attendance->entry_location }}</td>
                                        <td>
                                            @if($attendance->entry_latitude && $attendance->entry_longitude)
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#mapModalEntry{{ $attendance->id }}">
                                                <i class="fas fa-map-marker-alt"></i> Lihat Map
                                            </button>
                                            @else
                                            <span class="text-muted">Tidak ada data lokasi</span>
                                            @endif
                                        </td>
                                        <td>{{ Carbon\Carbon::parse($attendance->updated_at)->format('H:i:s') }}</td>
                                        <td>{{ $attendance->exit_location }}</td>
                                        <td>
                                            @if($attendance->exit_latitude && $attendance->exit_longitude)
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#mapModalExit{{ $attendance->id }}">
                                                <i class="fas fa-map-marker-alt"></i> Lihat Map
                                            </button>
                                            @else
                                            <span class="text-muted">Tidak ada data lokasi</span>
                                            @endif
                                        </td>
                                        @elseif($attendance->registered == 'no')
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('d-m-Y') }}</td>
                                        <td><h5 class="text-center"><span class="badge badge-pill badge-danger">Absen</span> </h5></td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        @elseif($attendance->registered == 'sun')
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('d-m-Y') }}</td>
                                        <td><h5 class="text-center"><span class="badge badge-pill badge-info">Minggu</span> </h5></td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        @elseif($attendance->registered == 'leave')
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('d-m-Y') }}</td>
                                        <td><h5 class="text-center"><span class="badge badge-pill badge-info">Leave</span> </h5></td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        @elseif($attendance->registered == 'holiday')
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('d-m-Y') }}</td>
                                        <td><h5 class="text-center"><span class="badge badge-pill badge-success">Hari Libur</span> </h5></td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        <td class="text-center">Belum Ada Riwayat</td>
                                        @else
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('d-m-Y') }}</td>
                                        <td><h5 class="text-center"><span class="badge badge-pill badge-warning">Setengah Jam Kerja</span> </h5></td>
                                        <td>{{ Carbon\Carbon::parse($attendance->created_at)->format('H:i:s') }}</td>
                                        <td>{{ $attendance->entry_location }}</td>
                                        <td>
                                            @if($attendance->entry_latitude && $attendance->entry_longitude)
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#mapModalEntry{{ $attendance->id }}">
                                                <i class="fas fa-map-marker-alt"></i> Lihat Map
                                            </button>
                                            @else
                                            <span class="text-muted">Tidak ada data lokasi</span>
                                            @endif
                                        </td>
                                        <td> - </td>
                                        <td> - </td>
                                        <td> - </td>
                                        @endif
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            @else
                            <div class="alert alert-info text-center" style="width:50%; margin: 0 auto">
                                <h4>Data Tidak Ada</h4>
                            </div>
                            @endif

                        </div>
                    </div>
                    <!-- general form elements -->

                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->

    <!-- Modals for Maps -->
    @foreach($attendances as $attendance)
        @if($attendance->entry_latitude && $attendance->entry_longitude)
        <div class="modal fade" id="mapModalEntry{{ $attendance->id }}" tabindex="-1" role="dialog" aria-labelledby="mapModalEntryLabel{{ $attendance->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="mapModalEntryLabel{{ $attendance->id }}">Lokasi Absensi Masuk - {{ Carbon\Carbon::parse($attendance->created_at)->format('d-m-Y H:i:s') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <iframe src="https://maps.google.com/maps?q={{ $attendance->entry_latitude }},{{ $attendance->entry_longitude }}&output=embed" width="100%" height="400" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @if($attendance->exit_latitude && $attendance->exit_longitude)
        <div class="modal fade" id="mapModalExit{{ $attendance->id }}" tabindex="-1" role="dialog" aria-labelledby="mapModalExitLabel{{ $attendance->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="mapModalExitLabel{{ $attendance->id }}">Lokasi Absensi Keluar - {{ Carbon\Carbon::parse($attendance->updated_at)->format('d-m-Y H:i:s') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <iframe src="https://maps.google.com/maps?q={{ $attendance->exit_latitude }},{{ $attendance->exit_longitude }}&output=embed" width="100%" height="400" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        @endif
    @endforeach

@endsection
@section('extra-js')

<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            responsive:true,
            autoWidth: false,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'collection',
                    text: 'Export',
                    buttons: ['copy','excel', 'csv', 'pdf']
                }
            ]
        });
        $('#date_range').daterangepicker({
            "maxDate": new Date(),
            "locale": {
                "format": "DD-MM-YYYY",
            }
        })
    });
</script>
@endsection
