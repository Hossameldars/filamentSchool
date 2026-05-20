<?php

namespace App\Models;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'governorate',
        'category',
        'educational_administrations',
    ];

    protected $casts = [
        'category' => 'string',
    ];
    public function teachers()
{
    return $this->hasMany(Teacher::class);
}
}