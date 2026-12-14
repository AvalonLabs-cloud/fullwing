<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyCreateProfileRequest;
use App\Http\Requests\JobSeekerRegistrationRequest;
use App\Http\Requests\PhoneNumberRequest;
use App\Http\Requests\RegisterFormRequest;
use App\Http\Requests\SelectRoleRequest;
use App\Models\RegistrationPhase;
use App\Models\User;
use App\RegistrationPhase as RegistrationPhaseEnum;
use App\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class RegistrationController extends Controller
{
    public function showRegistrationForm()
    {
        return Inertia::render('Registration/Registration', [
            'countryCodes' => config('countryCode'),
        ]);
    }

    public function register(RegisterFormRequest $request)
    {
        $validatedData = $request->validated();

        try {

            $user = User::create([
                'name' => $validatedData['fullName'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'phone_number' => $validatedData['countryCode'].$validatedData['phoneNumber'],
            ]);

            RegistrationPhase::updateOrCreate(
                ['user_id' => $user->id],
                ['phase' => RegistrationPhaseEnum::RoleSelection]
            );
            Auth::login($user, true);

            return response()->json([
                'success' => true,
                'message' => 'Operation completed successfully.',
            ], 200);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'failure' => true,
                'message' => 'Operation failed.',
            ], 404);
        }
    }

    public function selectRole()
    {
        return Inertia::render('Registration/SelectRole');
    }

    public function providePhoneNumber()
    {
        return Inertia::render(
            'Registration/ProvidePhoneNumber',
            [
                'countryCodes' => config('countryCode'),
            ]
        );
    }

    public function storePhoneNumber(PhoneNumberRequest $request)
    {
        $data = $request->validated();

        $user = User::find(auth('web')->id());
        $user->phone_number = $data['countryCode'].$data['phoneNumber'];
        $user->save();

        RegistrationPhase::updateOrCreate(
            ['user_id' => $user->id],
            ['phase' => RegistrationPhaseEnum::RoleSelection]
        );

        return response()->json([
            'success' => true,
            'message' => 'Operation completed successfully.',
        ], 200);
    }

    public function chooseRole(SelectRoleRequest $request)
    {
        $user = User::find(auth('web')->id());
        Log::info('role validation result', $request->validated());
        switch ($request->validated()['role']) {
            case 'job_seeker':
                RegistrationPhase::updateOrCreate(
                    ['user_id' => $user->id],
                    ['phase' => RegistrationPhaseEnum::JobSeekerProfileInfo]
                );
                $user->role()->create([
                    'role' => Role::JobSeeker,
                ]);
                break;
            case 'employer':
                RegistrationPhase::updateOrCreate(
                    ['user_id' => $user->id],
                    ['phase' => RegistrationPhaseEnum::EmployerProfileInfo]
                );
                $user->role()->create([
                    'role' => Role::Employer,
                ]);
                break;
        }
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Operation completed successfully.',
            'redirect' => $user->role->role === Role::JobSeeker ? 'job-seeker-registration' : 'employer-registration',
        ], 200);
    }

    public function jobSeekerRegistration()
    {
        return Inertia::render('Registration/JobSeekerProfileInfo', [
            'industry' => config('supportedJobCategories'),
        ]);
    }

    public function storeJobSeekerRegistration(JobSeekerRegistrationRequest $request)
    {
        $validated = $request->validated();
        $user = User::find(auth('web')->id());
        $newPhoto = null;
        $oldPhoto = null;
        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')
                ->store('jobSeekerProfile/pic', 'public');
        }
        if (array_key_exists('portfolioUrl', $validated)) {
            $validated['portfolio_url'] = $validated['portfolioUrl'];
            unset($validated['portfolioUrl']);
        }
        if ($newPhoto) {
            $oldPhoto = $user->jobSeekerProfile?->photo_path;
            $validated['photo_path'] = $newPhoto;
        }
        $user->jobSeekerProfile()->create(
            $validated,
        );
        $user->registration_completed = true;
        $user->save();

        return response([
            'success' => 'Account Created Successfully',
        ], 200);
    }

    public function redirectToJobSeekerDashboard()
    {
        return Inertia::render('JobSeeker/DashBoard', [
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
        ]);
    }

    public function employerProfileRegistration()
    {
        return Inertia::render('Registration/EmployerProfileInfo', [
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'industry' => config('supportedJobCategories'),
        ]);
    }

    public function storeCreateCompanyProfile(CompanyCreateProfileRequest $request)
    {
        Log::info('company profile body', $request->toArray());
        $validated = $request->validated();

        if ($request->hasFile('companyPhoto')) {
            $validated['company_photo'] =
                $request->file('companyPhoto')
                    ->store('companies', 'public');
        }

        $user = User::find(auth('web')->id());
        $user->companyProfile()->create([
            'user_id' => auth('web')->id(),
            'company_name' => $validated['companyName'],
            'company_photo' => $validated['company_photo'] ?? null,
            'company_location' => $validated['companyLocation'] ?? null,
            'company_description' => $validated['companyDescription'] ?? null,
            'company_website' => $validated['companyWebsite'] ?? null,
        ]);
        $user->registration_completed = true;
        $user->save();

        return response([
            'success' => 'Account Created Successfully.',
        ], 200);
    }

    public function redirectToEmployerDashboard()
    {
        return Inertia::render('Employer/Index', [
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
        ]);
    }
}
