<?php

namespace App\Http\Controllers\Employee;

use App\Expense;
use App\Employee;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Intervention\Image\ImageManagerStatic as Image;
use Illuminate\Support\Facades\Log;

class ExpenseController extends Controller
{
    public function index () {
        $employee = Auth::user()->employee;
        $data = [
            'employee' => $employee,
            'expenses' => $employee->expenses
        ];
        return view('employee.expenses.index')->with($data);
    }

    public function create () {
        $employee = Auth::user()->employee;
        $departemen = DB::table('departments')->where('id', $employee->department_id)->first();

        // Cari absensi hari ini berdasarkan tanggal created_at
        $today = date('Y-m-d');
        $absen = DB::table('attendances')
            ->where('employee_id', $employee->id)
            ->whereDate('created_at', $today)
            ->first();

        $jumlah_jam_lembur = 0;
        $upah_lembur = 0;
        $jam_absen_out = null;

        if ($absen) {
            // Gunakan waktu updated_at sebagai waktu keluar jika tersedia
            $exit_time = $absen->updated_at ?? $absen->created_at;
            $jam_absen_out = date('H:i', strtotime($exit_time));

            // Konversi waktu ke format timestamp untuk perhitungan akurat
            // Buat tanggal referensi hari ini untuk waktu lembur
            $today = date('Y-m-d');
            $exit_timestamp = strtotime($exit_time);
            $overtime_start_timestamp = strtotime($today . ' ' . $departemen->overtime_start);
            $overtime_end_timestamp = strtotime($today . ' ' . $departemen->overtime_end);

            // Jika waktu akhir lembur lebih kecil dari waktu mulai, berarti melewati tengah malam
            if ($overtime_end_timestamp < $overtime_start_timestamp) {
                $overtime_end_timestamp += 86400; // Tambah 24 jam
            }

            // Jika waktu keluar melewati waktu mulai lembur
            if ($exit_timestamp > $overtime_start_timestamp) {
                // Hitung selisih waktu dalam jam (dengan desimal untuk menit)
                $selisih_detik = $exit_timestamp - $overtime_start_timestamp;
                $jumlah_jam_lembur = round($selisih_detik / 3600, 2); // Konversi ke jam dengan 2 desimal

                // Pastikan tidak melebihi waktu akhir lembur
                if ($exit_timestamp > $overtime_end_timestamp) {
                    $selisih_detik = $overtime_end_timestamp - $overtime_start_timestamp;
                    $jumlah_jam_lembur = round($selisih_detik / 3600, 2);
                }

                $upah_lembur = $departemen->overtime_cost * $jumlah_jam_lembur;
            }
        }

        $data = [
            'employee' => $employee,
            'jam_absen_out' => $jam_absen_out,
            'jumlah_jam_lembur' => $jumlah_jam_lembur,
            'overtime_cost' => $departemen->overtime_cost,
            'upah_lembur' => $upah_lembur,
            'has_attendance_today' => !is_null($absen)
        ];
        return view('employee.expenses.create')->with($data);
    }

    public function store(Request $request, $employee_id) {
        $data = [
            'employee' => Auth::user()->employee
        ];

        // Validasi bahwa karyawan sudah absen hari ini
        $today = date('Y-m-d');
        $absen = DB::table('attendances')
            ->where('employee_id', $employee_id)
            ->whereDate('created_at', $today)
            ->first();

        if (!$absen) {
            $request->session()->flash('error', 'Anda belum melakukan absensi hari ini. Tidak dapat mengajukan lembur.');
            return redirect()->route('employee.expenses.create')->with($data);
        }

        $this->validate($request, [
            'reason' => 'required',
            'description' => 'required',
            'amount' => 'required | numeric',
            'receipt' => 'image | nullable'
        ]);

        // Photo upload
        if ($request->hasFile('receipt')) {
            // GET FILENAME
            $filename_ext = $request->file('receipt')->getClientOriginalName();
            // GET FILENAME WITHOUT EXTENSION
            $filename = pathinfo($filename_ext, PATHINFO_FILENAME);
            // GET EXTENSION
            $ext = $request->file('receipt')->getClientOriginalExtension();
            //FILNAME TO STORE
            $filename_store = $filename.'_'.time().'.'.$ext;

            // Create receipts directory if it doesn't exist
            $receiptsPath = public_path('storage/receipts');
            if (!file_exists($receiptsPath)) {
                mkdir($receiptsPath, 0755, true);
            }

            // UPLOAD IMAGE
            $image = $request->file('receipt');
            $image_resize = Image::make($image->getRealPath());
            $image_resize->resize(300, 300);
            $image_resize->save($receiptsPath . DIRECTORY_SEPARATOR . $filename_store);
        }
        Log::info('Data yang akan disimpan:', [
            'employee_id' => $employee_id,
            'reason' => $request->input('reason'),
            'description' => $request->input('description'),
            'amount' => $request->input('amount'),
            'receipt' => $filename_store ?? null
        ]);

        Expense::create([
            'employee_id' => $employee_id,
            'reason' => $request->input('reason'),
            'description' => $request->input('description'),
            'amount' => $request->input('amount'),
            'receipt' => $filename_store ?? null
        ]);
        $request->session()->flash('success', 'Pengajuan Lembur Berhasil Dikirim, silahkan tunggu status approval');
        return redirect()->route('employee.expenses.create')->with($data);
    }

    public function edit($expense_id) {
        $expense = Expense::findOrFail($expense_id);
        Gate::authorize('employee-expenses-access', $expense);
        return view('employee.expenses.edit')->with('expense', $expense);
    }

    public function update(Request $request, $expense_id) {
        $expense = Expense::findOrFail($expense_id);
        Gate::authorize('employee-expenses-access', $expense);
        $data = [
            'employee' => Auth::user()->employee
        ];
        $this->validate($request, [
            'reason' => 'required',
            'description' => 'required',
            'amount' => 'required | numeric',
            'receipt' => 'image | nullable'
        ]);
        $expense->reason = $request->reason;
        $expense->description = $request->description;
        $expense->amount = $request->amount;
        if ($request->hasFile('receipt')) {
            $old_filepath = public_path(DIRECTORY_SEPARATOR.'storage'.DIRECTORY_SEPARATOR.'receipts'.DIRECTORY_SEPARATOR. $expense->receipt);
            if(file_exists($old_filepath)) {
                unlink($old_filepath);
            }
            // GET FILENAME
            $filename_ext = $request->file('receipt')->getClientOriginalName();
            // GET FILENAME WITHOUT EXTENSION
            $filename = pathinfo($filename_ext, PATHINFO_FILENAME);
            // GET EXTENSION
            $ext = $request->file('receipt')->getClientOriginalExtension();
            //FILNAME TO STORE
            $filename_store = $filename.'_'.time().'.'.$ext;
            // UPLOAD IMAGE
            // $path = $request->file('receipt')->storeAs('public'.DIRECTORY_SEPARATOR.'employee_photos', $filename_store);
            // add new file name
            $image = $request->file('receipt');
            $image_resize = Image::make($image->getRealPath());
            $image_resize->resize(300, 300);
            $image_resize->save(public_path(DIRECTORY_SEPARATOR.'storage/receipts/'.DIRECTORY_SEPARATOR.$filename_store));
            $expense->receipt = $filename_store;
        }
        $expense->save();
        $request->session()->flash('success', 'Pengajuan Lembur Berhasil Di Update');
        return redirect()->route('employee.expenses.index');
    }

    public function destroy($expense_id) {
        $expense = Expense::findOrFail($expense_id);
        Gate::authorize('employee-expenses-access', $expense);
        $filepath = public_path(DIRECTORY_SEPARATOR.'storage'.DIRECTORY_SEPARATOR.'receipts'.DIRECTORY_SEPARATOR. $expense->receipt);
        if (file_exists($filepath)) {
            File::delete($filepath);
        }
        $expense->delete();
        request()->session()->flash('success', 'Data Pengajuan Lembur Berhasil Di Hapus');
        return redirect()->route('employee.expenses.index');
    }
}
