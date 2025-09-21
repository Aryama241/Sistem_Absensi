<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Employee;
use App\Department;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index()
    {
        $employees = Employee::with('department')->paginate(10);
        return view('admin.employees.index', compact('employees'));
    }

    /**
     * Display a simple listing of employees (similar to attendance view).
     */
    public function indexSimple()
    {
        $employees = Employee::with('department')->paginate(10);
        return view('admin.employees.employees_list', compact('employees'));
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create()
    {
        $departments = Department::all();
        return view('admin.employees.create', compact('departments'));
    }

    /**
     * Store a newly created employee.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|in:male,female',
            'dob' => 'required|date',
            'join_date' => 'required|date',
            'desg' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'salary' => 'required|numeric',
            'photo' => 'nullable|image|max:2048',
            'phone' => 'nullable|string|max:20',
            'entry_time' => 'nullable|date_format:H:i',
            'exit_time' => 'nullable|date_format:H:i'
        ]);

        $employee = Employee::create($validated);

        return redirect()->route('admin.employees.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an employee.
     */
    public function edit($employee_id)
    {
        $employee = Employee::findOrFail($employee_id);
        $departments = Department::all();
        return view('admin.employees.edit', compact('employee', 'departments'));
    }

    /**
     * Update the specified employee.
     */
    public function update(Request $request, $employee_id)
    {
        $employee = Employee::findOrFail($employee_id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|in:male,female',
            'dob' => 'required|date',
            'join_date' => 'required|date',
            'desg' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'salary' => 'required|numeric',
            'photo' => 'nullable|image|max:2048',
            'phone' => 'nullable|string|max:20',
            'entry_time' => 'nullable|date_format:H:i',
            'exit_time' => 'nullable|date_format:H:i'
        ]);

        $employee->update($validated);

        return redirect()->route('admin.employees.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    /**
     * Remove the specified employee.
     */
    public function destroy($employee_id)
    {
        $employee = Employee::findOrFail($employee_id);
        // Hapus semua data terkait
        $employee->expenses()->delete();
        $employee->attendance()->delete();
        $employee->leave()->delete();

        // Hapus user terkait jika ada
        if ($employee->user) {
            $employee->user->delete();
        }

        // Hapus karyawan
        $employee->delete();
        return redirect()->route('admin.employees.index')->with('success', 'Karyawan berhasil dihapus.');
    }

    /**
     * Display employee profile.
     */
    public function employeeProfile($employee_id)
    {
        $employee = Employee::findOrFail($employee_id);
        return view('admin.employees.profile', compact('employee'));
    }

    /**
     * Display attendance management.
     */
    public function attendance()
    {
        $date = request('date', date('d-m-Y'));

        // Convert date format if provided
        if (request()->has('date')) {
            $date = request('date');
            $formattedDate = \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        } else {
            $formattedDate = date('Y-m-d');
        }

        // Get all employees with their attendance for the selected date
        $employees = \App\Employee::with(['attendance' => function($query) use ($formattedDate) {
            $query->whereDate('created_at', $formattedDate)->latest()->limit(1);
        }])->get();

        // Map attendance to attendanceToday for compatibility
        foreach ($employees as $employee) {
            $employee->attendanceToday = $employee->attendance->first();
        }

        // Get attendance data with coordinates for map display
        $attendanceWithCoords = \App\Attendance::whereDate('created_at', $formattedDate)
            ->whereNotNull('entry_latitude')
            ->whereNotNull('entry_longitude')
            ->with('employee')
            ->get();

        return view('admin.employees.attendance-enhanced', compact('employees', 'date', 'attendanceWithCoords'));
    }

    /**
     * Delete attendance record.
     */
    public function attendanceDelete($attendance_id)
    {
        $attendance = \App\Attendance::findOrFail($attendance_id);
        $attendance->delete();

        return redirect()->route('admin.employees.attendance')->with('success', 'Absensi berhasil dihapus.');
    }
}
