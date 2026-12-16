<?php

namespace App\Http\Controllers;

use App\Models\CompanyHoliday;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CompanyHolidayController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'per_page' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        $query = CompanyHoliday::query()->orderBy('date');
        $totalHolidays = $query->count();
        $perPage = min((int) ($validated['per_page'] ?? 10), max($totalHolidays, 1));

        return view('company-holidays.index', [
            'holidays' => $query->paginate($perPage)->withQueryString(),
            'perPage' => $perPage,
        ]);
    }

    public function create(): View
    {
        return view('company-holidays.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        if (CompanyHoliday::query()->whereDate('date', $validated['date'])->exists()) {
            throw ValidationException::withMessages([
                'date' => 'A company holiday already exists on this date.',
            ]);
        }

        CompanyHoliday::create($validated);

        return redirect()
            ->route('company-holidays.index')
            ->with('success', 'Company holiday added.');
    }

    public function edit(CompanyHoliday $companyHoliday): View
    {
        return view('company-holidays.edit', compact('companyHoliday'));
    }

    public function update(Request $request, CompanyHoliday $companyHoliday): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        if (CompanyHoliday::query()
            ->whereDate('date', $validated['date'])
            ->whereKeyNot($companyHoliday->id)
            ->exists()) {
            throw ValidationException::withMessages([
                'date' => 'A company holiday already exists on this date.',
            ]);
        }

        $companyHoliday->update($validated);

        return redirect()
            ->route('company-holidays.index')
            ->with('success', 'Company holiday updated.');
    }

    public function destroy(CompanyHoliday $companyHoliday): RedirectResponse
    {
        $companyHoliday->delete();

        return redirect()
            ->route('company-holidays.index')
            ->with('success', 'Company holiday removed.');
    }
}
