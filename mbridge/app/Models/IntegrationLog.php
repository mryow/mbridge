<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IntegrationLog extends Model
{
    use HasFactory;

    protected $table = 'integration_logs';

    protected $guarded = [];

    public function employee()
    {
        return $this->belongsTo(EmployeeMoodle::class, 'employee_moodle_id');
    }
}
