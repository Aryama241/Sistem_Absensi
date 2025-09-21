<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;
use App\Department;
use App\Employee;
use App\Role;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\ImageManagerStatic as Image;

class RegisterController extends Controller
{

    use RegistersUsers;

    public function create() {
        $data = [
            'departments' => Department::all(),
            'desgs' => ['Manajer', 'Asisten Manajer', 'Kepala Divisi', 'Staff', 'HRD', 'Magang']
        ];

        // Check if this is called from admin route
        if (request()->is('admin/*')) {
            return view('admin.employees.register')->with($data);
        }

        return view('auth.register.create')->with($data);
    }

    public function store(Request $request) {
        $this->validate($request, [
            'first_name' => 'required',
            'last_name' => 'required',
            'sex' => 'required',
            'desg' => 'required',
            'department_id' => 'required',
            'salary' => 'required|numeric',
            'email' => 'required|email',
            'photo' => 'image|nullable',
            'password' => 'required|confirmed|min:6',
            'entry_time' => 'nullable|date_format:H:i',
            'exit_time' => 'nullable|date_format:H:i'
        ]);
        $user = User::create([
            'name' => $request->first_name.' '.$request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        // Determine role based on user type (admin or employee)
        $roleName = $request->has('is_admin') ? 'admin' : 'employee';
        $role = Role::where('name', $roleName)->first();
        $user->roles()->attach($role);

        // Convert date format from DD-MM-YYYY to YYYY-MM-DD
        $dob = \Carbon\Carbon::createFromFormat('d-m-Y', $request->dob)->format('Y-m-d');
        $join_date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->join_date)->format('Y-m-d');

        $employeeDetails = [
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'sex' => $request->sex,
            'dob' => $dob,
            'join_date' => $join_date,
            'desg' => $request->desg,
            'department_id' => $request->department_id,
            'salary' => $request->salary,
            'photo'  => 'user.png',
            'entry_time' => $request->entry_time,
            'exit_time' => $request->exit_time
        ];
        // Photo upload
        if ($request->hasFile('photo')) {
            // GET FILENAME
            $filename_ext = $request->file('photo')->getClientOriginalName();
            // GET FILENAME WITHOUT EXTENSION
            $filename = pathinfo($filename_ext, PATHINFO_FILENAME);
            // GET EXTENSION
            $ext = $request->file('photo')->getClientOriginalExtension();
            //FILNAME TO STORE
            $filename_store = $filename.'_'.time().'.'.$ext;
            // UPLOAD IMAGE
            // $path = $request->file('photo')->storeAs('public'.DIRECTORY_SEPARATOR.'employee_photos', $filename_store);
            // add new file name
            $image = $request->file('photo');
            $image_resize = Image::make($image->getRealPath());
            $image_resize->resize(300, 300);
            $image_resize->save(public_path(DIRECTORY_SEPARATOR.'storage'.DIRECTORY_SEPARATOR.'employee_photos'.DIRECTORY_SEPARATOR.$filename_store));
            $employeeDetails['photo'] = $filename_store;
        }

        Employee::create($employeeDetails);

        $successMessage = $roleName == 'admin' ? 'Admin berhasil ditambahkan!' : 'Karyawan berhasil ditambahkan!';
        $request->session()->flash('success', $successMessage);

        // Check if this is called from admin route
        if (request()->is('admin/*')) {
            return redirect()->route('admin.employees.index');
        }

        return back();
    }
}
