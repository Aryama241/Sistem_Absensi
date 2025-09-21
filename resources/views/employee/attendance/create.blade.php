@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Register Absensi</h1>
                </div>
                <!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('employee.index') }}">Dashboard Karyawan</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Register Absensi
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
                <div class="col-lg-8 mx-auto">
                    <!-- general form elements -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-calendar-check"></i> Absensi Hari ini <?php $time=date("H:i:s"); $dt=date("d-M-Y"); echo $dt." ".$time;?>
                            </h3>
                        </div>
                        <!-- /.card-header -->
                        @include('messages.alerts')
                        <!-- form start -->
                        @if (!$attendance)
                        <form role="form" method="post" action="{{ route('employee.attendance.store', $employee->id) }}" >
                        @else
                        <form role="form" method="post" action="{{ route('employee.attendance.update', $attendance->id) }}" >
                            @method('PUT')
                        @endif
                            @csrf
                            <div class="card-body">
                                <?php if(date('h')>=17) { echo "Absensi Ditutup"; } else { ?>
                                @if (!$attendance)
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="entry_time">
                                                <i class="fas fa-clock"></i> Waktu Absensi
                                            </label>
                                            <input
                                            type="text"
                                            class="form-control text-center"
                                            name="entry_time"
                                            id="entry_time"
                                            placeholder="--:--:--"
                                            disabled
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="entry_location">
                                                <i class="fas fa-map-marker-alt"></i> Lokasi Absensi
                                            </label>
                                            <input
                                            type="text"
                                            class="form-control text-center"
                                            id="entry_loc"
                                            placeholder="Memuat Lokasi..."
                                            disabled
                                            />
                                            <input type="text" name="entry_location" name="entry_location"
                                            id="entry_location" hidden>
                                            <input type="text" name="entry_latitude" id="entry_latitude" hidden>
                                            <input type="text" name="entry_longitude" id="entry_longitude" hidden>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="entry_ip">
                                                <i class="fas fa-network-wired"></i> IP Address
                                            </label>
                                            <input
                                            type="text"
                                            class="form-control text-center"
                                            id="entry_ip"
                                            name="entry_ip"
                                            placeholder="X.X.X.X"
                                            disabled
                                            />
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="entry_time">
                                                <i class="fas fa-clock"></i> Waktu Absensi
                                            </label>
                                            <input
                                            type="text"
                                            value="{{ Carbon\Carbon::parse($attendance->created_at)->format('d-m-Y,  H:i:s') }}"
                                            class="form-control text-center"
                                            name="entry_time"
                                            id="entry_time"
                                            placeholder="--:--:--"
                                            disabled
                                            style="background: #333; color:#f4f4f4"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="entry_location">
                                                <i class="fas fa-map-marker-alt"></i> Lokasi Absensi
                                            </label>
                                            <input
                                            type="text"
                                            class="form-control text-center"
                                            name="entry_location"
                                            value="{{ $attendance->entry_location }}"
                                            placeholder="..."
                                            disabled
                                            style="background: #333; color:#f4f4f4"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="entry_ip">
                                                <i class="fas fa-network-wired"></i> IP Address
                                            </label>
                                            <input
                                            type="text"
                                            class="form-control text-center"
                                            id="entry_ip"
                                            value="{{ $attendance->entry_ip }}"
                                            name="entry_ip"
                                            placeholder="X.X.X.X"
                                            disabled
                                            style="background: #333; color:#f4f4f4"
                                            />
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @if (!$registered_attendance)
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exit_time">
                                                <i class="fas fa-clock"></i> Waktu Selesai
                                            </label>
                                            <input
                                            type="text"
                                            class="form-control text-center"
                                            name="exit_time"
                                            id="exit_time"
                                            placeholder="--:--:--"
                                            disabled
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exit_location">
                                                <i class="fas fa-map-marker-alt"></i> Lokasi Selesai
                                            </label>
                                            <input
                                            type="text"
                                            class="form-control text-center"
                                            id="exit_loc"
                                            @if ($attendance)
                                            placeholder="Memuat Lokasi..."

                                            @else
                                            placeholder="..."

                                            @endif
                                            disabled
                                            />
                                            <input type="text" name="exit_location"
                                            id="exit_location" hidden>
                                            <input type="text" name="exit_latitude" id="exit_latitude" hidden>
                                            <input type="text" name="exit_longitude" id="exit_longitude" hidden>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exit_ip">
                                                <i class="fas fa-network-wired"></i> IP Address
                                            </label>
                                            <input
                                            type="text"
                                            class="form-control text-center"
                                            id="exit_ip"
                                            name="exit_ip"
                                            placeholder="X.X.X.X"
                                            disabled
                                            />
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exit_time">
                                                <i class="fas fa-clock"></i> Waktu Selesai
                                            </label>
                                            <input
                                            type="text"
                                            class="form-control text-center"
                                            name="exit_time"
                                            id="exit_time"
                                            value="{{ Carbon\Carbon::parse($attendance->updated_at)->format('d-m-Y,  H:i:s') }}"
                                            placeholder="--:--:--"
                                            disabled
                                            style="background: #333; color:#f4f4f4"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exit_location">
                                                <i class="fas fa-map-marker-alt"></i> Lokasi Selesai
                                            </label>
                                            <input
                                            type="text"
                                            class="form-control text-center"
                                            name="exit_location"
                                            value="{{ $attendance->exit_location }}"
                                            placeholder="..."
                                            disabled
                                            style="background: #333; color:#f4f4f4"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exit_ip">
                                                <i class="fas fa-network-wired"></i> IP Address
                                            </label>
                                            <input
                                            type="text"
                                            class="form-control text-center"
                                            id="exit_ip"
                                            name="exit_ip"
                                            value="{{ $attendance->exit_ip }}"
                                            placeholder="X.X.X.X"
                                            disabled
                                            style="background: #333; color:#f4f4f4"
                                            />
                                        </div>
                                    </div>
                                </div>
                                @endif


                            </div>
                            <!-- /.card-body -->
                            @if (!$registered_attendance)
                            <div class="card-footer" >
                                @if (!$attendance)
                                <button type="submit" class="btn btn-primary p-3" style="font-size:1.2rem" disabled>
                                    <i class="fas fa-sign-in-alt"></i> Absen Masuk
                                </button>
                                @else
                                <button type="submit" class="btn btn-primary pull-right p-3" style="font-size:1.2rem">
                                    <i class="fas fa-sign-out-alt"></i> Absen Keluar/Selesai
                                </button>
                                @endif
                            </div>
                            @endif
                        <?php } ?>

                        </form>
                    </div>

                    <!-- Map Section -->
                    <div class="card card-info mt-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-map"></i> Lokasi Absensi Anda
                            </h3>
                        </div>
                        <div class="card-body">
                            <div id="map-container" style="height: 300px; width: 100%; border: 1px solid #ddd; border-radius: 5px; background: #f8f9fa;">
                                <iframe id="map-iframe" src="" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                            </div>
                            <p class="text-muted mt-2">
                                <i class="fas fa-info-circle"></i> Peta akan diperbarui setelah lokasi Anda dideteksi. Pastikan GPS aktif dan izinkan akses lokasi.
                            </p>
                        </div>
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
// var x = document.getElementById("demo");
// if('geolocation' in navigator) {
//     console.log('gl available');
//     navigator.geolocation.getCurrentPosition(position => {
//         console.log('sda');
//     })
// }
// function getLocation() {
//     if (navigator.geolocation) {
//         console.log('getting location')
//         navigator.geolocation.getCurrentPosition(showPosition);
//     } else {
//         x.innerHTML = "Geolocation is not supported by this browser.";
//     }
// }

// function showPosition(position) {
//     x.innerHTML = "Latitude: " + position.coords.latitude +
//     "<br>Longitude: " + position.coords.longitude;
// }
// /attendance/get-location
$(document).ready(function() {
    if ("geolocation" in navigator) {
        console.log("gl available");
        navigator.geolocation.getCurrentPosition(position => {
            console.log(position.coords.latitude + "," + position.coords.longitude);

            $.post("/employee/attendance/get-location",
            {
                lat: position.coords.latitude,
                lon: position.coords.longitude,
                '_token': $('meta[name=csrf-token]').attr('content'),
            }
            , function(data) {
                console.log(!'{{ $registered_attendance }}')

                // Set waktu klien
                var currentTime = new Date().toLocaleTimeString('en-GB');
                $('#entry_time').val(currentTime);
                if('{{ $attendance }}') {
                    $('#exit_time').val(currentTime);
                }

                // Validasi lokasi Rumah Sakit
                if (data.includes("Rumah Sakit")) {
                    $('#entry_loc').val(data);
                    $('#entry_location').val(data);
                    $('#entry_latitude').val(position.coords.latitude);
                    $('#entry_longitude').val(position.coords.longitude);
                    if('{{ $attendance }}') {
                        $('#exit_loc').val(data);
                        $('#exit_location').val(data);
                        $('#exit_latitude').val(position.coords.latitude);
                        $('#exit_longitude').val(position.coords.longitude);
                    }

                    // Enable tombol submit jika di area Rumah Sakit
                    $('button[type="submit"]').prop('disabled', false);

                    // Update map
                    $('#map-iframe').attr('src', 'https://maps.google.com/maps?q=' + position.coords.latitude + ',' + position.coords.longitude + '&output=embed');
                } else {
                    $('#entry_loc').val(data);
                    $('#entry_location').val(data);
                    $('#entry_latitude').val(position.coords.latitude);
                    $('#entry_longitude').val(position.coords.longitude);
                    if('{{ $attendance }}') {
                        $('#exit_loc').val(data);
                        $('#exit_location').val(data);
                        $('#exit_latitude').val(position.coords.latitude);
                        $('#exit_longitude').val(position.coords.longitude);
                    }

                    // Warning jika diluar area
                    alert('Peringatan: Anda berada diluar area Rumah Sakit. Absensi tetap dicatat.');

                    // Update map anyway
                    $('#map-iframe').attr('src', 'https://maps.google.com/maps?q=' + position.coords.latitude + ',' + position.coords.longitude + '&output=embed');
                }
            });
        }, function() {
            $('#address').val('Denied Permission to retreive location');
            $('#entry_loc').val('Lokasi tidak tersedia');
            $('#entry_location').val('Lokasi tidak tersedia');
            $('#map-iframe').attr('src', 'https://maps.google.com/maps?q=0,0&output=embed');
        });
    } else {
        $('#address').html("Location not available");
        $('#entry_loc').val('Geolocation tidak didukung');
        $('#entry_location').val('Geolocation tidak didukung');
        $('#map-iframe').attr('src', 'https://maps.google.com/maps?q=0,0&output=embed');
    }
});
</script>
@endsection
