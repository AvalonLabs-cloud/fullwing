<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'location',
    'bio',
    'industry',
    'skills',
    'portfolio_url',
    'photo_path',
    'work_experience',
])]
class JobSeekerProfile extends Model
{


    protected function casts(): array
    {
        return [
            'skills' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
