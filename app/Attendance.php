<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    //
    protected $fillable = ['employee_id', 'entry_ip', 'entry_time', 'entry_location', 'entry_latitude', 'entry_longitude', 'exit_ip', 'exit_location', 'exit_latitude', 'exit_longitude', 'time'];

    public function employee() {
        return $this->belongsTo('App\Employee');
    }
}
