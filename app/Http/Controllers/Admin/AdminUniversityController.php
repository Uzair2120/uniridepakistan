<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UniversityRequest;
use App\Models\City;
use App\Models\University;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AdminUniversityController extends Controller
{
    public function index(): View
    {
        $universities = University::query()
            ->with('city')
            ->withCount(['users', 'rides'])
            ->orderBy('name')
            ->paginate(20);

        return view('admin.universities.index', ['universities' => $universities]);
    }

    public function create(): View
    {
        $cities = City::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.universities.create', ['cities' => $cities]);
    }

    public function store(UniversityRequest $request): RedirectResponse
    {
        $university = University::query()->create($request->validated());

        Log::info('Admin created university', [
            'admin_id' => $request->user()->id,
            'action' => 'create_university',
            'target_id' => $university->id,
        ]);

        return redirect()
            ->route('admin.universities.index')
            ->with('success', "University {$university->name} created.");
    }

    public function edit(University $university): View
    {
        $cities = City::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.universities.edit', [
            'university' => $university,
            'cities' => $cities,
        ]);
    }

    public function update(UniversityRequest $request, University $university): RedirectResponse
    {
        $university->update($request->validated());

        Log::info('Admin updated university', [
            'admin_id' => $request->user()->id,
            'action' => 'update_university',
            'target_id' => $university->id,
        ]);

        return redirect()
            ->route('admin.universities.index')
            ->with('success', "University {$university->name} updated.");
    }

    public function destroy(Request $request, University $university): RedirectResponse
    {
        if ($university->users()->exists() || $university->rides()->exists()) {
            return back()->with('error', 'Cannot delete this university because users or rides still reference it.');
        }

        try {
            $universityId = $university->id;
            $university->delete();
        } catch (QueryException) {
            return back()->with('error', 'Cannot delete this university because it is referenced by existing records.');
        }

        Log::info('Admin deleted university', [
            'admin_id' => $request->user()->id,
            'action' => 'delete_university',
            'target_id' => $universityId,
        ]);

        return redirect()
            ->route('admin.universities.index')
            ->with('success', 'University deleted.');
    }
}
