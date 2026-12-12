<?php

namespace App\Http\Controllers;

use App\Models\JobSeekerProfile;
use Inertia\Inertia;
use Illuminate\Http\Request;

class TalentPoolController extends Controller
{
    public function index(JobSeekerProfile $jobSeekerProfile){
        return Inertia::render('TalentPool/TalentDetail', [
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'job_seeker_profile' => $jobSeekerProfile,
        ]);
    }
}
