<?php

namespace App\Models;

use App\Policies\PositionApplicantPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(PositionApplicantPolicy::class)]
class PositionApplicant extends Model
{
    use HasFactory;
        protected $fillable = [
        'candidate_name',
        'email',
        'position_id',
        'user_id',
        'resume_file',
        'portfolio_link',
        'cover_letter',
    ];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }
        public function user()
    {
        return $this->belongsTo(User::class);
    }
}
