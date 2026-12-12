<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePositionRequest;
use App\Models\Position;
use App\Models\PositionApplicant;
use App\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Middleware as MiddlewareAttribute;
use Illuminate\Support\Facades\Log;

class PositionController extends Controller
{
    #[MiddlewareAttribute('is_employer')]
    public function index(Request $request): Response
    {

        return Inertia::render('Employer/Jobs/Index', [
            'Jobs' => $this->getJobsQuery($request)->paginate(15)->withQueryString(),
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'filterList' => $this->getFilterList(),
        ]);
    }

    #[MiddlewareAttribute('is_employer')]
    public function filter(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['nullable', 'string'],
            'workplace_type' => ['nullable', 'string'],
            'category' => ['nullable', 'string'],
            'location' => ['nullable', 'string'],
        ]);
        return Inertia::render('Employer/Jobs/Index', [
            'Jobs' => $this->getJobsQuery($request)->paginate(15)->withQueryString(),
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'filterList' => $this->getFilterList(),
        ]);
    }

    protected function getFilterList(): array
    {
        $positions = Position::where('employer_id', auth('web')->id())
            ->select(['employment_type', 'workplace_type', 'category', 'location'])
            ->get();
        return [
            'employment_type' => $positions->pluck('employment_type')->filter()->unique()->values()->all(),
            'workplace_type'  => $positions->pluck('workplace_type')->filter()->unique()->values()->all(),
            'category'        => $positions->pluck('category')->filter()->unique()->values()->all(),
            'location'        => $positions->pluck('location')->filter()->unique()->values()->all(),
        ];
    }



    protected function getJobsQuery(Request $request)
    {
        $filters = collect($request)
            ->mapWithKeys(function ($value, $key) {
                $lower_key = Str::lower($key);
                $snake_key = Str::snake($lower_key);
                $lower_value = is_string($value) ? Str::lower($value) : $value;

                return [$snake_key => $lower_value];
            })
            ->toArray();

        return Position::query()
            ->where('employer_id', auth('web')->id())
            ->withcount('applications')
            ->when(
                !empty($filters['search']),
                function ($query) use ($filters) {
                    $search_term = $filters['search'];
                    $query->where(function ($query) use ($search_term) {
                        $query->where('title', 'like', "%{$search_term}%")
                            ->or_where('department', 'like', "%{$search_term}%")
                            ->or_where('description', 'like', "%{$search_term}%")
                            ->or_where('location', 'like', "%{$search_term}%");
                    });
                }
            )
            ->when(
                !empty($filters['employment_type']) &&
                    $filters['employment_type'] !== 'all',
                fn($query) => $query->where(
                    'employment_type',
                    $filters['employment_type']
                )
            )
            ->when(
                !empty($filters['workplace_type']) &&
                    $filters['workplace_type'] !== 'all',
                fn($query) => $query->where(
                    'workplace_type',
                    $filters['workplace_type']
                )
            )
            ->when(
                !empty($filters['category']) &&
                    $filters['category'] !== 'all',
                fn($query) => $query->where(
                    'category',
                    $filters['category']
                )
            )
            ->when(
                !empty($filters['location']) &&
                    $filters['location'] !== 'all',
                fn($query) => $query->where(
                    'location',
                    $filters['location']
                )
            )
            ->latest();
    }
    public function seekerIndex(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'employment_type' => [
                'nullable',
                'in:full_time,part_time,contract,internship,temporary',
            ],
            'workplace_type' => [
                'nullable',
                'in:onsite,remote,hybrid',
            ],
            'experience_level' => [
                'nullable',
                'in:entry,intermediate,senior,lead,executive',
            ],
            'salary_min' => ['nullable', 'integer', 'min:0'],
        ]);

        $jobs = Position::query()
            ->published()
            ->with('employer:id,name')
            ->search($filters['search'] ?? null)

            ->when($filters['location'] ?? null, function ($query, $location) {
                $query->where('location', 'like', "%{$location}%");
            })

            ->when($filters['employment_type'] ?? null, function ($query, $type) {
                $query->where('employment_type', $type);
            })

            ->when($filters['workplace_type'] ?? null, function ($query, $type) {
                $query->where('workplace_type', $type);
            })

            ->when($filters['experience_level'] ?? null, function ($query, $level) {
                $query->where('experience_level', $level);
            })

            ->when($filters['salary_min'] ?? null, function ($query, $salary) {
                $query->where('salary_max', '>=', $salary);
            })

            ->latest('published_at')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Seeker/Jobs/Index', [
            'jobs' => $jobs,
            'filters' => $filters,
        ]);
    }


    #[MiddlewareAttribute('is_employer')]
    public function create(): Response
    {
        return Inertia::render('Employer/Jobs/Create', [
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'category' => config('supportedJobCategories'),
        ]);
    }

    #[MiddlewareAttribute('is_employer')]
    public function store(StorePositionRequest $request)
    {
        $validated = $request->validated();
        $validated['employer_id'] = $request->user()->id;
        $validated['slug'] = Str::slug($validated['title'])
            . '-' . Str::lower(Str::random(6));

        $job = Position::create($validated);

        return response()->json([
            'success' => 'job created successfully',
        ]);
    }

    #[MiddlewareAttribute('is_employer')]
    public function show(Request $request, Position $position): Response
    {
        $position->loadCount('applications');
        $applicants = PositionApplicant::query()
            ->where('position_id', $position->id)
            ->with('position:id,title')
            ->latest()
            ->paginate(10);

        return Inertia::render('Employer/Jobs/Show', [
            'job' => $position,
            'type' => auth('web')->user()->role->role->value,
            'applicants' => $applicants,
            'user' => auth('web')->user(),
            'formType' => 'show'
        ]);
    }

    #[MiddlewareAttribute('is_employer')]
    public function edit(Position $position): Response
    {

        return Inertia::render('Employer/Jobs/Edit', [
            'job' => $position,
            'user' => auth('web')->user(),
            'type' => auth('web')->user()->role->role->value,
            'formType' => 'update'
        ]);
    }

    #[MiddlewareAttribute('is_employer')]
    public function update(Request $request, Position $position)
    {
        // Gate::authorize('update', $job);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'array'],
            'requirements.*' => ['string', 'max:500'],
            'responsibilities' => ['nullable', 'array'],
            'responsibilities.*' => ['string', 'max:500'],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => [
                'required',
                Rule::in([
                    'full_time',
                    'part_time',
                    'contract',
                    'internship',
                    'temporary',
                ]),
            ],
            'workplace_type' => [
                'required',
                Rule::in(['onsite', 'remote', 'hybrid']),
            ],
            'experience_level' => [
                'required',
                Rule::in([
                    'entry',
                    'intermediate',
                    'senior',
                    'lead',
                    'executive',
                ]),
            ],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => [
                'nullable',
                'integer',
                'min:0',
                'gte:salary_min',
            ],
            'salary_currency' => ['required', 'string', 'size:3'],
        ]);
        $position->update($validated);
        return response()->json([
            'success' => 'Job Updated',
        ]);
    }

    #[MiddlewareAttribute('is_employer')]
    public function destroy(Position $position): RedirectResponse
    {
        $position->delete();
        return redirect()
            ->route('positions.index')
            ->with('success', 'Job deleted successfully.');
    }

    #[MiddlewareAttribute('is_job_seeker')]
    public function showJobDetailsToJobSeeker(Position $position)
    {
        return Inertia::render('Employer/Jobs/Show', [
            'job' => $position,
            'type' => 'job_seeker',
            'user' => auth('web')->user(),
            'formType' => 'show'
        ]);;
    }
}
