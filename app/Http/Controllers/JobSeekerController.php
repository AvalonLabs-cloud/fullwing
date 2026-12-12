<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class JobSeekerController extends Controller
{
    public function jobSeekerListingSearch(Request $request)
    {
        return Inertia::render('JobSeeker/SearchListings', [
            'Jobs' => $this->getJobsQueryForSeeker($request)->paginate(15)->withQueryString(),
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'filterList' => $this->getFilterListForSeeker(),
        ]);
    }

    protected function getFilterListForSeeker(): array
    {
        $positions = Position::select(['employment_type', 'workplace_type', 'category', 'location'])
            ->get();
        return [
            'employment_type' => $positions->pluck('employment_type')->filter()->unique()->values()->all(),
            'workplace_type'  => $positions->pluck('workplace_type')->filter()->unique()->values()->all(),
            'category'        => $positions->pluck('category')->filter()->unique()->values()->all(),
            'location'        => $positions->pluck('location')->filter()->unique()->values()->all(),
        ];
    }


    protected function getJobsQueryForSeeker(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['nullable', 'string'],
            'workplace_type' => ['nullable', 'string'],
            'category' => ['nullable', 'string'],
            'location' => ['nullable', 'string'],
        ]);

        return Position::query()
            ->when(
                !empty($validated['search']),
                function ($query) use ($validated) {
                    $search = $validated['search'];
                    $query->where(function ($query) use ($search) {
                        $query->where('title', 'LIKE', "%{$search}%")
                            ->orWhere('department', 'LIKE', "%{$search}%")
                            ->orWhere('description', 'LIKE', "%{$search}%")
                            ->orWhere('location', 'LIKE', "%{$search}%");
                    });
                }
            )
            ->when(
                !empty($validated['employment_type']) &&
                    $validated['employment_type'] !== 'all',
                fn($query) => $query->where(
                    'employment_type',
                    $validated['employment_type']
                )
            )
            ->when(
                !empty($validated['category']) &&
                    $validated['category'] !== 'all',
                fn($query) => $query->where(
                    'category',
                    $validated['category']
                )
            )
            ->when(
                !empty($validated['workplace_type']) &&
                    $validated['workplace_type'] !== 'all',
                fn($query) => $query->where(
                    'workplace_type',
                    $validated['workplace_type']
                )
            )
            ->when(
                !empty($validated['location']) &&
                    $validated['location'] !== 'all',
                fn($query) => $query->where(
                    'location',
                    $validated['location']
                )
            )
            ->latest();
    }

    public function jobSeekerJobReccomendations(Request $request)
    {

        $validated = $request->validate([
            'workplace_type' => ['nullable', 'string', 'max:150'],
            'employment_type' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
        ]);

        return Inertia::render('JobSeeker/ReccomendationPage', [
            'Jobs' =>  Position::where('category', auth('web')->user()->jobSeekerProfile->industry)
                ->when(
                    !empty($validated['workplace_type']) &&
                        $validated['workplace_type'] !== 'all',
                    fn($query) => $query->where(
                        'workplace_type',
                        $validated['workplace_type']
                    )
                )
                ->when(
                    !empty($validated['employment_type']) &&
                        $validated['employment_type'] !== 'all',
                    fn($query) => $query->where(
                        'employment_type',
                        $validated['employment_type']
                    )
                )
                ->when(
                    !empty($validated['location']) &&
                        $validated['location'] !== 'all',
                    fn($query) => $query->where(
                        'location',
                        $validated['location']
                    )
                )->latest()->paginate(20),
            'type' => auth('web')->user()->role->role->value,
            'user' => auth('web')->user(),
            'filterList' => $this->getFilterList(category: auth('web')->user()->jobSeekerProfile->industry),
        ]);
    }


    protected function getFilterList(string $category): array
    {
        $positions = Position::where('category', $category)
            ->select(['employment_type', 'workplace_type', 'location'])
            ->get();
        return [
            'employment_type' => $positions->pluck('employment_type')->filter()->unique()->values()->all(),
            'workplace_type'  => $positions->pluck('workplace_type')->filter()->unique()->values()->all(),
            'location'        => $positions->pluck('location')->filter()->unique()->values()->all(),
        ];
    }
}
