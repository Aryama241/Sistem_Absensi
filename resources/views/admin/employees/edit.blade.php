@extends('layouts.app')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Edit Data Karyawan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.employees.index') }}">Data Karyawan</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Edit Data Karyawan</h3>
                        </div>
                        <form method="POST" action="{{ route('admin.employees.update', $employee->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="first_name">Nama Depan</label>
                                            <input type="text" class="form-control" id="first_name" name="first_name" value="{{ $employee->first_name }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="last_name">Nama Belakang</label>
                                            <input type="text" class="form-control" id="last_name" name="last_name" value="{{ $employee->last_name }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="desg">Posisi/Jabatan</label>
                                            <input type="text" class="form-control" id="desg" name="desg" value="{{ $employee->desg }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="department_id">Departemen</label>
                                            <select class="form-control" id="department_id" name="department_id" required>
                                                @foreach($departments as $department)
                                                    <option value="{{ $department->id }}" {{ $employee->department_id == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="salary">Gaji</label>
                                            <input type="number" class="form-control" id="salary" name="salary" value="{{ $employee->salary }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="join_date">Tanggal Bergabung</label>
                                            <input type="date" class="form-control" id="join_date" name="join_date" value="{{ \Carbon\Carbon::parse($employee->join_date)->format('Y-m-d') }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="sex">Jenis Kelamin</label>
                                            <select class="form-control" id="sex" name="sex" required>
                                                <option value="male" {{ $employee->sex == 'male' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="female" {{ $employee->sex == 'female' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="dob">Tanggal Lahir</label>
                                            <input type="date" class="form-control" id="dob" name="dob" value="{{ isset($employee->dob) ? (\Carbon\Carbon::parse($employee->dob)->format('Y-m-d')) : '' }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone">Nomor Telepon</label>
                                            <input type="text" class="form-control" id="phone" name="phone" value="{{ $employee->phone }}" placeholder="Contoh: 08123456789">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="entry_time">Waktu Masuk Kerja</label>
                                            <input type="time" class="form-control" id="entry_time" name="entry_time" value="{{ $employee->entry_time }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exit_time">Waktu Keluar Kerja</label>
                                            <input type="time" class="form-control" id="exit_time" name="exit_time" value="{{ $employee->exit_time }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
