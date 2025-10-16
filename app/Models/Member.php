<?php
// app/Models/Member.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'birth_date',
        'gender',
        'status',
        'registration_date',
        'notes'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'registration_date' => 'date',
    ];

    public function getGenderTextAttribute()
    {
        return $this->gender == 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getStatusTextAttribute()
    {
        return $this->status == 'active' ? 'Aktif' : 'Nonaktif';
    }

    public function getAgeAttribute()
    {
        return $this->birth_date ? $this->birth_date->age : null;
    }
}