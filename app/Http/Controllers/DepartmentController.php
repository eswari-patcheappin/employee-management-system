<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        $query = Department::withCount('employees');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $departments = $query->orderBy('name')->get();

        $totalDepartments = Department::count();
        $totalEmployees = Employee::count();

        $activeDepartments = Department::has('employees')->count();

        return view('departments.index', compact(
            'departments',
            'totalDepartments',
            'totalEmployees',
            'activeDepartments'
        ));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'description' => 'nullable|string',
        ]);

        Department::create($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departments', 'name')->ignore($department->id),
            ],
            'description' => 'nullable|string',
        ]);

        $department->update($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        // Prevent deletion if employees are assigned.
        if ($department->employees()->exists()) {
            return redirect()
                ->route('departments.index')
                ->with(
                    'error',
                    'Cannot delete this department because employees are assigned to it. Reassign employees first.'
                );
        }

        try {
            $department->delete();

            return redirect()
                ->route('departments.index')
                ->with('success', 'Department deleted successfully.');

        } catch (QueryException $exception) {

            // Foreign key constraint protection.
            if (($exception->errorInfo[1] ?? null) === 1451) {
                return redirect()
                    ->route('departments.index')
                    ->with(
                        'error',
                        'This department cannot be deleted because related records exist.'
                    );
            }

            throw $exception;
        }
    }
}
