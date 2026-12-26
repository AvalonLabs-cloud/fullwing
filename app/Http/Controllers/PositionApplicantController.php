<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Models\CompanyProfile;
use App\Models\JobSeekerProfile;
use App\Models\Position;
use App\Models\PositionApplicant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PositionApplicantController extends Controller
{
    public function index(Request $request)
    {
        $positionApplicantAndPosition = PositionApplicant::whereHas('position', function ($query) {
            $query->where('employer_id', auth('web')->id());
        })
            ->with(['position', 'user'])
            ->paginate(15);

        return Inertia::render('Candidate/CandidateIndex', [
            'candidates' => $positionApplicantAndPosition,
            'candidateIndexType' => 'index',
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
        ]);
    }

    public function JobSeekerApplicationPage(Position $position)
    {
        return Inertia::render('JobSeeker/ApplicationPage', [
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'position' => $position::with('employer.companyProfile')->first(),
        ]);
    }

    public function candidateSearch(Request $request)
    {
        $filter = $request->query('filter');
        $candidates = JobSeekerProfile::with(['user'])->when($filter, function ($query, $filter) {
            $query->where(function ($query) use ($filter) {
                $query->where('bio', 'LIKE', "%{$filter}%")
                    ->orWhere('work_experience', 'LIKE', "%{$filter}%")
                    ->orWhere('location', 'LIKE', "%{$filter}%")
                    ->orWhere('skills', 'LIKE', "%{$filter}%");
            });
        })->latest()->paginate(10);

        return Inertia::render(
            'Candidate/CandidateSearch',
            [
                'type' => 'search',
                'candidates' => $candidates,
                'userType' => auth('web')->user()->role->role->value,
                'user' => auth('web')->user(),
            ]
        );
    }

    public function store(StoreApplicationRequest $request, Position $position)
    {
        $validated = $request->validated();

        $storedPath = null;
        if ($request->hasFile('resume_file')) {
            $storedPath = $request->file('resume_file')->store('resumes', 'public');
        }

        $applicant = DB::transaction(function () use ($position, $storedPath, $validated) {
            return PositionApplicant::create([
                'position_id' => $position->id,
                'user_id' => auth('web')->id(),
                'candidate_name' => $validated['candidate_name'],
                'email' => $validated['email'],
                'resume_file' => $storedPath,
                'portfolio_link' => $validated['portfolio_link'] ?? null,
                'cover_letter' => $validated['cover_letter'] ?? null,
            ]);
        });

        return Inertia::render('JobSeeker/ApplicationsList');
    }

    public function update(
        Request $request,
        PositionApplicant $applicationCandidate
    ) {
        $validated = $request->validate([
            'candidate_name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255'],
            'position_id' => ['sometimes', 'required', 'exists:positions,id'],
            'resume_file' => [
                'sometimes',
                'required',
                'file',
                'mimes:pdf,doc,docx',
                'max:15120',
            ],
            'portfolio_link' => ['nullable', 'url', 'max:2048'],
            'cover_letter' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('resume_file')) {
            $newResume = $request->file('resume_file')
                ->store('resumes', 'public');

            Storage::disk('public')->delete(
                $applicationCandidate->resume_file
            );

            $validated['resume_file'] = $newResume;
        }

        $applicationCandidate->update($validated);

        return response()->json([
            'message' => 'Application updated successfully.',
            'candidate' => $applicationCandidate->fresh()->load('position'),
        ]);
    }

    public function destroy(PositionApplicant $applicationCandidate)
    {
        Storage::disk('public')->delete(
            $applicationCandidate->resume_file
        );

        $applicationCandidate->delete();

        return response()->json([
            'message' => 'Application deleted successfully.',
        ]);
    }

    public function filter(Request $request)
    {
        $filter = $request->query('filter');
        $candidates = PositionApplicant::query()
            ->with(['position', 'user'])
            ->when($filter, function ($query, $filter) {
                $query->where(function ($query) use ($filter) {
                    $query->where('candidate_name', 'LIKE', "%{$filter}%")
                        ->orWhere('email', 'LIKE', "%{$filter}%")
                        ->orWhere('cover_letter', 'LIKE', "%{$filter}%");
                });
            })
            ->paginate(10)
            ->withQueryString();

        return Inertia::render(
            'Candidate/CandidateSearch',
            [
                'candidates' => $candidates,
                'user' => auth('web')->user(),
                'type' => 'search',
            ]
        );
    }

    public function applicationsList(Request $request)
    {
        $applications = $this->applicantListFilter($request)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render(
            'JobSeeker/ApplicationsList',
            [
                'applications' => $applications,
                'type' => 'job_seeker',
                'user' => auth('web')->user(),
                'filters' => $request->only(['search']),
            ]
        );
    }

    protected function applicantListFilter(Request $request)
    {
        $search = $request->input('search');

        return PositionApplicant::with('position')
            ->where('user_id', auth('web')->id())
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $searchableColumns = [
                        'candidate_name',
                        'email',
                        'resume_file',
                        'portfolio_link',
                        'cover_letter',
                    ];

                    foreach ($searchableColumns as $column) {
                        $subQuery->orWhere($column, 'LIKE', "%{$search}%");
                    }

                    $subQuery->orWhereHas('position', function ($positionQuery) use ($search) {
                        $positionQuery->where('category', 'LIKE', "%{$search}%");
                    });
                });
            });
    }

    public function applicantDetail(PositionApplicant $positionApplicant)
    {
        return Inertia::render(
            'Candidate/CandidateView',
            [
                'candidate' => auth('web')->user()->role->role->value === 'employer'
                    ? $positionApplicant->load(['position', 'user'])
                    : ($positionApplicant->user->id === auth('web')->id()
                        ? $positionApplicant->load(['position', 'user'])
                        : $positionApplicant),
                'type' => auth('web')->user()->role->role->value,
                'user' => auth('web')->user(),
            ]
        );
    }

    public function applicantDetailEdit(PositionApplicant $positionApplicant)
    {
        return Inertia::render(
            'Candidate/CandidateEdit',
            [
                'application' => $positionApplicant,
                'type' => 'job-seeker',
            ]
        );
    }

    public function applicantDetailEditStore(PositionApplicant $positionApplicant)
    {
        return Inertia::render('Candidate/CandidateEdit');
    }

    public function viewAllCompanies(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'company_location' => ['nullable', 'string', 'max:150'],
        ]);

        return Inertia::render('JobSeeker/CompaniesList', [
            'companies' => CompanyProfile::query()
                ->addSelect([
                    'open_roles_count' => Position::selectRaw('count(*)')
                        ->whereColumn('positions.employer_id', 'company_profiles.user_id'),
                ])->when(
                    ! empty($validated['search']),
                    function ($query) use ($validated) {
                        $search = $validated['search'];
                        $query->where(function ($query) use ($search) {
                            $query->where('company_name', 'LIKE', "%{$search}%")
                                ->orWhere('company_location', 'LIKE', "%{$search}%")
                                ->orWhere('company_description', 'LIKE', "%{$search}%");
                        });
                    }
                )
                ->when(
                    ! empty($validated['company_name']) &&
                        $validated['company_name'] !== 'all',
                    fn ($query) => $query->where(
                        'company_name',
                        $validated['company_name']
                    )
                )
                ->when(
                    ! empty($validated['company_location']) &&
                        $validated['company_location'] !== 'all',
                    fn ($query) => $query->where(
                        'company_location',
                        $validated['company_location']
                    )
                )
                ->latest()
                ->paginate(10),
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'filterList' => $this->getFilterListForSeekerSearchingForCompanies(),
        ]);
    }

    public function companyDetail(CompanyProfile $companyProfile)
    {
        $validated = request()->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'workplace_type' => ['nullable', 'string', 'max:150'],
            'employment_type' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
        ]);

        return Inertia::render('JobSeeker/CompanyPage', [
            'company_details' => $companyProfile,
            'company_listings' => Position::where('employer_id', $companyProfile->user_id)->when(
                ! empty($validated['search']),
                function ($query) use ($validated) {
                    $search = $validated['search'];
                    $query->where(function ($query) use ($search) {
                        $query->where('title', 'LIKE', "%{$search}%")
                            ->orWhere('description', 'LIKE', "%{$search}%")
                            ->orWhere('requirements', 'LIKE', "%{$search}%")
                            ->orWhere('responsibilities', 'LIKE', "%{$search}%");
                    });
                }
            )
                ->when(
                    ! empty($validated['workplace_type']) &&
                        $validated['workplace_type'] !== 'all',
                    fn ($query) => $query->where(
                        'workplace_type',
                        $validated['workplace_type']
                    )
                )
                ->when(
                    ! empty($validated['employment_type']) &&
                        $validated['employment_type'] !== 'all',
                    fn ($query) => $query->where(
                        'employment_type',
                        $validated['employment_type']
                    )
                )
                ->when(
                    ! empty($validated['category']) &&
                        $validated['category'] !== 'all',
                    fn ($query) => $query->where(
                        'category',
                        $validated['category']
                    )
                )
                ->when(
                    ! empty($validated['location']) &&
                        $validated['location'] !== 'all',
                    fn ($query) => $query->where(
                        'location',
                        $validated['location']
                    )
                )->latest()->paginate(20),
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'filterList' => $this->getFilterList($companyProfile->user_id),
        ]);
    }

    public function profile()
    {
        return Inertia::render('JobSeeker/ProfileView', [
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'jobSeekerProfile' => auth('web')->user()->jobSeekerProfile,
            'jobCategories' => config('supportedJobCategories'),
        ]);
    }

    protected function getFilterListForSeekerSearchingForCompanies(): array
    {
        $positions = CompanyProfile::select(['company_name', 'company_location'])->get();

        return [
            'company_name' => $positions->pluck('company_name')->filter()->unique()->values()->all(),
            'company_location' => $positions->pluck('company_location')->filter()->unique()->values()->all(),
        ];
    }

    protected function getFilterList(int $employer_id): array
    {
        $positions = Position::where('employer_id', $employer_id)
            ->select(['employment_type', 'workplace_type', 'category', 'location'])
            ->get();

        return [
            'employment_type' => $positions->pluck('employment_type')->filter()->unique()->values()->all(),
            'workplace_type' => $positions->pluck('workplace_type')->filter()->unique()->values()->all(),
            'category' => $positions->pluck('category')->filter()->unique()->values()->all(),
            'location' => $positions->pluck('location')->filter()->unique()->values()->all(),
        ];
    }

    public function candidateReccomendations(Request $request, Position $position)
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
        ]);

        return Inertia::render('Employer/ReccomendationPage', [
            'user' => auth('web')->user(),
            'type' => auth('web')->user()->role->role->value,
            'candidates' => JobSeekerProfile::where('industry', $position->category)->when(
                ! empty($validated['search']),
                function ($query) use ($validated) {
                    $search = $validated['search'];
                    $query->where(function ($query) use ($search) {
                        $query->where('bio', 'LIKE', "%{$search}%")
                            ->orWhere('skills', 'LIKE', "%{$search}%")
                            ->orWhere('work_experience', 'LIKE', "%{$search}%")
                            ->orWhere('portfolio_url', 'LIKE', "%{$search}%");
                    });
                }
            )
                ->when(! empty($validated['name']) && $validated['name'] !== 'all', function ($query) use ($validated) {
                    $query->whereHas('user', function ($userQuery) use ($validated) {
                        $userQuery->where('name', 'like', '%'.$validated['name'].'%');
                    });
                })
                ->when(
                    ! empty($validated['location']) &&
                        $validated['location'] !== 'all',
                    fn ($query) => $query->where(
                        'location',
                        $validated['location']
                    )
                )->latest()->paginate(20),
            'filterList' => $this->getCandidateReccomendationList(auth('web')->user()->companyProfile),
            'positionId' => $position->id,
        ]);
    }

    public function download(PositionApplicant $positionApplicant)
    {
        if (! $positionApplicant->resume_file || ! Storage::disk('public')->exists($positionApplicant->resume_file)) {
            abort(404, 'Resume file not found.');
        }

        $extension = pathinfo($positionApplicant->resume_file, PATHINFO_EXTENSION);
        $downloadName = str($positionApplicant->candidate_name)->slug().'-resume.'.$extension;

        return Storage::disk('public')->download($positionApplicant->resume_file, $downloadName);
    }

    protected function getCandidateReccomendationList(CompanyProfile $companyProfile)
    {
        $candidates = JobSeekerProfile::where('industry', $companyProfile->industry)
            ->with('user:id,name')
            ->select(['user_id', 'location'])
            ->get();

        return [
            'location' => $candidates->pluck('location')->filter()->unique()->values()->all(),
            'name' => $candidates->pluck('user.name')->filter()->unique()->values()->all(),
        ];
    }

        public function delete(PositionApplicant $positionApplicant)
    {
        $positionApplicant->delete();

        return back()->with('success', 'Application withdrawn successfully.');
    }
}
