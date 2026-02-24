<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personel extends Model
{
    protected $fillable = [
        'user_id',
        'gender',
        'phone',
        'is_active',
        'join_at',
        'address',
        'photo',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'join_at'   => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getGenderLabelAttribute(): string
    {
        return $this->gender === 'male' ? 'Laki-laki' : 'Perempuan';
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->is_active ? 'Aktif' : 'Nonaktif';
    }

}
