<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'overtime_start', 'overtime_end', 'overtime_cost'];

    public function employee() {
        return $this->hasMany('App\Employee');
    }
}
