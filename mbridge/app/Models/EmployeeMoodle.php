<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeMoodle extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'employee_moodle';

    protected $guarded = [];

    protected $casts = [
        'emp_active_status' => 'boolean',
        'last_moodle_sync' => 'datetime',
    ];
}
