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

    // Makes sure the eight programs exist, so every course dropdown offers them.
    public static function syncChoices(): void
    {
        foreach (self::CHOICES as $code => $name) {
            self::firstOrCreate(['code' => $code], ['name' => $name]);
        }
    }

    // Every course list for a dropdown: the eight programs are added first if missing.
    public static function forDropdown()
    {
        self::syncChoices();

        return self::orderBy('code')->get();
    }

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
