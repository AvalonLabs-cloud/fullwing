<?php

use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\JobSeekerController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PositionApplicantController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TalentPoolController;
use App\Http\Middleware\EmployerProfileInfoPhase;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\JobSeekerProfileInfoPhase;
use App\Http\Middleware\PhoneRegistationPhase;
use App\Http\Middleware\RoleSelectionPhase;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/job-seeker-dashboard')->middleware('guest');

Route::get('/register', [RegistrationController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [RegistrationController::class, 'register'])
    ->name('register-store')
    ->middleware(HandlePrecognitiveRequests::class);

Route::get('/google/oauth', [GoogleAuthController::class, 'redirect'])
    ->name('google.oauth');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('google.callback');

Route::get('/provide-phonenumber', [RegistrationController::class, 'providePhoneNumber'])
    ->name('providePhoneNumber')
    ->middleware(PhoneRegistationPhase::class);

Route::post('/provide-phonenumber', [RegistrationController::class, 'storePhoneNumber'])
    ->name('storePhoneNumber')
    ->middleware([PhoneRegistationPhase::class, HandlePrecognitiveRequests::class]);

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->middleware(HandlePrecognitiveRequests::class)
    ->name('login-authenticate');

Route::get('/role', [RegistrationController::class, 'selectRole'])
    ->name('selectRole')
    ->middleware(RoleSelectionPhase::class);

Route::post('/role', [RegistrationController::class, 'chooseRole'])
    ->name('storeRole')
    ->middleware([RoleSelectionPhase::class, HandlePrecognitiveRequests::class]);

Route::get('/job-seeker-registration', [RegistrationController::class, 'jobSeekerRegistration'])
    ->name('job-seeker-registration')
    ->middleware(JobSeekerProfileInfoPhase::class);

Route::post('/store-job-seeker-registration', [RegistrationController::class, 'storeJobSeekerRegistration'])
    ->name('store-job-seeker-registration')
    ->middleware(HandlePrecognitiveRequests::class);

Route::get('/employer-registration', [RegistrationController::class, 'employerProfileRegistration'])
    ->name('employer-registration')
    ->middleware(EmployerProfileInfoPhase::class);

Route::post('/store-employer-registration', [RegistrationController::class, 'storeCreateCompanyProfile'])
    ->name('store-employer-registration')
    ->middleware(HandlePrecognitiveRequests::class);

Route::middleware(['auth', 'is_registration_completed'])->group(function () {
    Route::middleware(['is_job_seeker'])->group(function () {
        Route::get('/job-seeker-dashboard', [RegistrationController::class, 'redirectToJobSeekerDashboard'])
            ->name('job-seeker-dashboard');
        Route::get('/job-seeker/joblistings', [JobSeekerController::class, 'jobSeekerListingSearch']);
        Route::get('/job-seeker/{position}/job-details', [PositionController::class, 'showJobDetailsToJobSeeker']);
        Route::get('/job-seeker/application/{position}', [PositionApplicantController::class, 'JobSeekerApplicationPage']);
        Route::post('/job-seeker/appply-to-job/{position}', [PositionApplicantController::class, 'store'])->middleware([HandleInertiaRequests::class]);
        Route::get('/job-seeker/appplicationList', [PositionApplicantController::class, 'applicationsList']);

        Route::get('/job-seeker/application-detail/{positionApplicant}', [PositionApplicantController::class, 'applicantDetail']);

        Route::get('/job-seeker/application-edit/{positionApplicant}', [PositionApplicantController::class, 'applicantDetailEdit'])
            ->middleware([
                'can:view_candidate_edit_page,positionApplicant',
            ]);

        Route::get('/job-seeker/company-list', [PositionApplicantController::class, 'viewAllCompanies']);
        Route::get('/company-detail/{companyProfile}', [PositionApplicantController::class, 'companyDetail']);
        Route::get('/job-seeker/profile', [PositionApplicantController::class, 'profile']);
        Route::post('/updateJobSeekerProfile', [SettingsController::class, 'updateJobSeekerProfile']);
        Route::get('/job-seeker/reccomendations', [JobSeekerController::class, 'jobSeekerJobReccomendations']);
             Route::post('/withdraw/application/{positionApplicant}', [PositionApplicantController::class, 'delete'])->middleware([
                'can:delete_application,positionApplicant'
            ]);
    });

    Route::middleware(['is_employer'])->group(function () {
        Route::get('/jobs/filter', [PositionController::class, 'filter'])
            ->name('employer.jobs.filter');
        Route::get('/candidate/{positionApplicant}', [PositionApplicantController::class, 'applicantDetail'])
            ->middleware(['can:view_candidate_detail,positionApplicant']);
        Route::get('job/candidates', [PositionApplicantController::class, 'index']);
        Route::get('/candidates/search', [PositionApplicantController::class, 'candidateSearch']);
        Route::get('/candidates/filter', [PositionApplicantController::class, 'filter'])
            ->name('candidates.filter');
        Route::get('/employer/profile', [SettingsController::class, 'showEmployerProfile']);
        Route::post('/employer/profile/update', [SettingsController::class, 'updateEmployerProfile'])->middleware(HandlePrecognitiveRequests::class);
        Route::get('/employer-dashboard', [RegistrationController::class, 'redirectToEmployerDashboard'])->name('employer-dashboard');
        Route::get('/talent/profile/{jobSeekerProfile}', [TalentPoolController::class, 'index']);
        Route::get('/employer/reccomendation/{position}', [PositionApplicantController::class, 'candidateReccomendations']);
    });

    Route::get('/positions', [PositionController::class, 'index'])
        ->name('positions.index');
    Route::get('/positions/create', [PositionController::class, 'create'])
        ->name('positions.create');
    Route::post('/positions', [PositionController::class, 'store'])
        ->name('positions.store')
        ->middleware(HandlePrecognitiveRequests::class);

    Route::get('/positions/filter', [PositionController::class, 'filter'])
        ->name('positions.filter');

    Route::get('/positions/{position}', [PositionController::class, 'show'])
        ->name('positions.show')
        ->middleware(['can:view,position']);

    Route::match(['patch'], '/positions/{position}/update', [PositionController::class, 'update'])
        ->name('positions.update');
    Route::get('/positions/{position}/edit', [PositionController::class, 'edit'])
        ->name('positions.edit');

    Route::delete('/positions/{position}', [PositionController::class, 'destroy'])
        ->name('positions.destroy')->middleware([
            'can:delete,position',
        ]);

    Route::get('/jobs', [PositionController::class, 'seekerIndex'])
        ->name('jobs.index');
    Route::get('/jobs/filter', [PositionController::class, 'seekerJobFilter'])
        ->name('jobs.filter');
    Route::get('/jobs/{position}', [PositionController::class, 'showJobDetailsToJobSeeker'])
        ->name('jobs.show');

    Route::get('/download-resume/{positionApplicant}', [PositionApplicantController::class, 'download']);

    Route::post('/logout', [LoginController::class, 'logout']);
});

Route::fallback(function () {
    return view('view-not-found')->with('message', 'Page not found');
});
