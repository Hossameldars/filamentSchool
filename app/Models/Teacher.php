<?php
// app/Models/Teacher.php

namespace App\Models;

use App\Models\School;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'name',
        'code',
        'status',
        'image',
        'type_job',
        'id_national',
        'phone_number',
        'graduated',
        'Specialization',
        'Job_title',
        'grade',
        'data_graduated',
        'Date_of_appointment',
        'Date_of_enrollment',
        'Job_staff',
        'school_id'
    ];

    protected $casts = [
        'data_graduated'      => 'date',
        'Date_of_appointment' => 'date',
        'Date_of_enrollment'  => 'date',
    ];

  
  public function school()
  {
    return $this->belongsTo(School::class,'school_id');
  }
    
}