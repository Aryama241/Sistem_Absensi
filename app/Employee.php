<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $dates = ['created_at', 'dob','updated_at', 'join_date'];
    protected $fillable = ['user_id', 'first_name', 'last_name', 'sex', 'dob', 'join_date', 'desg', 'department_id', 'salary', 'photo', 'phone', 'entry_time', 'exit_time'];
    public function user() {
        return $this->belongsTo('App\User');
    }

    public function department() {
        // return $this->hasOne('App\Department');
        return $this->belongsTo('App\Department');
    }

    public function attendance() {
        return $this->hasMany('App\Attendance');
    }

    public function attendanceToday() {
        return $this->hasOne('App\Attendance')->whereDate('created_at', date('Y-m-d'));
    }

    public function leave() {
        return $this->hasMany('App\Leave');
    }

    public function expenses() {
        return $this->hasMany('App\Expense');
    }
}
