<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    // The programs the school offers. Course codes must be one of these.
    public const CHOICES = [
        'BSIT' => 'BS Information Technology',
        'BSCA' => 'BS Customs Administration',
        'BSCrim' => 'BS Criminology',
        'BSN' => 'BS Nursing',
        'BSM' => 'BS Midwifery',
        'BEEd' => 'Bachelor of Elementary Education',
        'BSEd' => 'Bachelor of Secondary Education',
        'BSTM' => 'BS Tourism Management',
    ];

    protected $fillable = ['code', 'name'];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }
}
