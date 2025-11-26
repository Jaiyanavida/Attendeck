<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'year', 'course', 'department', 'qr_code'];

    public function subjects()
{
    return $this->belongsToMany(Subject::class);
}

public function attendances()
{
    return $this->hasMany(Attendance::class);
}
}

