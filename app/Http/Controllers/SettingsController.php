<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SettingsController extends Controller
{
    public function showEmployerProfile()
    {
        return Inertia::render('Employer/Profile/ProfileShow', [
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'company' => auth('web')->user()->companyProfile,
            'profile_pic' => Storage::url(auth('web')->user()->companyProfile->company_photo ?? null)
        ]);
    }

    public function updateEmployerProfile(Request $request)
    {
        $user = $request->user();
        $payload = $request->all();
        $userData = Arr::only($payload, [
            'name',
            'email',
            'phone_number',
        ]);
        $employers = Arr::only($payload, [
            'company_name',
            'company_photo',
            'company_location',
            'company_description',
            'company_website',
        ]);
        $remainingData = Arr::except($payload, [
            'name',
            'email',
            'phone_number',
            'company_name',
            'company_photo',
            'company_location',
            'company_description',
            'company_website',
        ]);

        DB::transaction(function () use ($user, $userData, $employers) {
            if (!empty($userData)) {
                $user->update($userData);
            }
            if (!empty($employers)) {
                $user->companyProfile()->updateOrCreate(
                    ['user_id' => $user->id],
                    $employers
                );
            }
        });

        return response()->json([
            'success' => 'profile changed succesfully',
        ]);
    }

    public function updateJobSeekerProfile(Request $request)
    {
        $user = $request->user();

        $payload = $request->all();

        $userData = Arr::only($payload, [
            'name',
            'email',
            'phone_number',
        ]);

        $jobSeekerProfileData = Arr::only($payload, [
            'location',
            'industry',
            'portfolio_url',
            'skills',
            'bio',
            'work_experience',
        ]);

        if (!empty($userData)) {
            $user->update($userData);
        }
        if (!empty($jobSeekerProfileData)) {
            $user->jobSeekerProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $jobSeekerProfileData
            );
        }

        return  response()->json([
            'success',
            'Profile updated successfully.'
        ]);
    }
}
