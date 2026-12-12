<?php

namespace App\Models;

use App\RegistrationPhase as RegistrationPhaseEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'phase'])]
class RegistrationPhase extends Model
{
    protected function casts()
    {
        return [
            'phase' => RegistrationPhaseEnum::class,
        ];
    }
}
