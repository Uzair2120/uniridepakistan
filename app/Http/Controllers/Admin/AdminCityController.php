<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CityRequest;
use App\Models\City;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AdminCityController extends Controller
{
    public function index(): View
    {
        $cities = City::query()
            ->withCount('universities')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.cities.index', ['cities' => $cities]);
    }

    public function create(): View
    {
        return view('admin.cities.create');
    }

    public function store(CityRequest $request): RedirectResponse
    {
        $city = City::query()->create($request->validated());

        Log::info('Admin created city', [
            'admin_id' => $request->user()->id,
            'action' => 'create_city',
            'target_id' => $city->id,
        ]);

        return redirect()
            ->route('admin.cities.index')
            ->with('success', "City {$city->name} created.");
    }

    public function edit(City $city): View
    {
        return view('admin.cities.edit', ['city' => $city]);
    }

    public function update(CityRequest $request, City $city): RedirectResponse
    {
        $city->update($request->validated());

        Log::info('Admin updated city', [
            'admin_id' => $request->user()->id,
            'action' => 'update_city',
            'target_id' => $city->id,
        ]);

        return redirect()
            ->route('admin.cities.index')
            ->with('success', "City {$city->name} updated.");
    }

    public function destroy(Request $request, City $city): RedirectResponse
    {
        if ($city->universities()->exists()) {
            return back()->with('error', 'Cannot delete this city because universities are still assigned to it.');
        }

        try {
            $cityId = $city->id;
            $city->delete();
        } catch (QueryException) {
            return back()->with('error', 'Cannot delete this city because it is referenced by existing records.');
        }

        Log::info('Admin deleted city', [
            'admin_id' => $request->user()->id,
            'action' => 'delete_city',
            'target_id' => $cityId,
        ]);

        return redirect()
            ->route('admin.cities.index')
            ->with('success', 'City deleted.');
    }
}
