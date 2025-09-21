@extends('layouts.app')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark"></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Dashboard Admin</a></li>
                        <li class="breadcrumb-item active">Daftar Karyawan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    @include('messages.alerts')
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title text-center">Daftar Karyawan</h3>
                        </div>
                        <div class="card-body">
                            @if($employees->count() > 0)
                                <!-- Info Pagination -->
                                <div class="mb-3">
                                    <p class="text-muted">
                                        Menampilkan {{ $employees->firstItem() }} hingga {{ $employees->lastItem() }} dari {{ $employees->total() }} entri
                                    </p>
                                </div>

                                <table class="table table-bordered table-striped table-hover" id="dataTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nama</th>
                                            <th>Department</th>
                                            <th>Jabatan</th>
                                            <th>Tanggal Bergabung</th>
                                            <th>Gaji</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($employees as $index => $employee)
                                        <tr>
                                            <td>{{ $employees->firstItem() + $index }}</td>
                                            <td>{{ $employee->first_name.' '.$employee->last_name }}</td>
                                            <td>{{ $employee->department->name ?? 'Tidak ada department' }}</td>
                                            <td>{{ $employee->desg }}</td>
                                            <td>{{ Carbon\Carbon::parse($employee->join_date)->format('d M, Y') }}</td>
                                            <td>Rp {{ number_format($employee->salary, 0, ',', '.') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.employees.profile', $employee->id) }}" class="btn btn-sm btn-info" title="Lihat Profil">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.employees.edit', $employee->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal{{ $employee->id }}" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <!-- Pagination Controls -->
                                <div class="mt-3 d-flex justify-content-end">
                                    {{ $employees->links('pagination::bootstrap-4') }}
                                </div>

                                <!-- Delete Modals -->
                                @foreach ($employees as $employee)
                                <div class="modal fade" id="deleteModal{{ $employee->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <p>Yakin ingin menghapus karyawan <strong>{{ $employee->first_name.' '.$employee->last_name }}</strong>?</p>
                                            </div>
                                            <div class="modal-footer justify-content-center">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                <form action="{{ route('admin.employees.delete', $employee->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="alert alert-info text-center">
                                    <h5><i class="icon fas fa-info"></i> Tidak Ada Data Karyawan</h5>
                                    <p>Belum ada karyawan yang terdaftar dalam sistem</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection

@section('extra-css')
<style>
    .pagination {
        margin-bottom: 0;
    }
    .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
    }
    .page-link {
        color: #007bff;
    }
</style>
@endsection

@section('extra-js')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            responsive: true,
            autoWidth: false,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'collection',
                    text: 'Export',
                    buttons: ['copy','excel', 'csv', 'pdf'],
                }
            ],
            // Disable DataTables pagination to use Laravel pagination
            paging: false,
            info: false,
            searching: true,
            ordering: true
        });
    });
</script>
@endsection
