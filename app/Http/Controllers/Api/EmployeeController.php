<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class EmployeeController extends Controller
{
    // GET: List employees

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
            'department_id' => 'nullable|integer|exists:departments,id',
            'status' => 'nullable|in:Active,Inactive',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = Employee::with('department');

        if ($request->filled('search')) {

            $search = $filters['search'];

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('designation', 'like', "%{$search}%");

            });
        }

        if ($request->filled('department_id')) {

            $query->where(
                'department_id',
                $filters['department_id']
            );
        }

        if ($request->filled('status')) {

            $query->where(
                'status',
                $filters['status']
            );
        }

        $employees = $query
            ->latest('id')
            ->paginate($filters['per_page'] ?? 10)
            ->withQueryString();

        return EmployeeResource::collection($employees)
            ->additional([
                'success' => true,
                'message' => 'Employees retrieved successfully.',
            ]);
    }

    // GET: View a single employee

    public function show(Employee $employee)
    {
        $employee->load('department');

        return (new EmployeeResource($employee))
            ->additional([
                'success' => true,
                'message' => 'Employee retrieved successfully.',
            ]);
    }

    // POST: Create employee

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|integer|exists:departments,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email',
            'phone' => 'required|string|max:20',
            'designation' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0|max:9999999999.99',
            'joining_date' => 'required|date_format:Y-m-d',
            'status' => 'required|in:Active,Inactive',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($validated['profile_image']);

        $imagePath = null;

        try {

            if ($request->hasFile('profile_image')) {

                $imagePath = $request
                    ->file('profile_image')
                    ->store('employees', 'public');

                if (!$imagePath) {
                    throw new RuntimeException(
                        'Image upload failed.'
                    );
                }

                $validated['profile_image'] = $imagePath;
            }

            $employee = Employee::create($validated);

        } catch (Throwable $exception) {

            if ($imagePath) {
                $this->deleteImage($imagePath);
            }

            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Unable to create employee.',
            ], 500);
        }

        $employee->load('department');

        return (new EmployeeResource($employee))
            ->additional([
                'success' => true,
                'message' => 'Employee created successfully.',
            ])
            ->response()
            ->setStatusCode(201);
    }

    // PUT / PATCH: Update employee

    public function update(
        Request $request,
        Employee $employee
    ) {
        $required = $request->isMethod('PATCH')
            ? 'sometimes|required'
            : 'required';

        $validated = $request->validate([
            'department_id' => $required . '|integer|exists:departments,id',

            'name' => $required . '|string|max:255',

            'email' => [
                ...explode('|', $required),
                'email',
                'max:255',
                Rule::unique('employees', 'email')
                    ->ignore($employee->id),
            ],

            'phone' => $required . '|string|max:20',

            'designation' => $required . '|string|max:255',

            'salary' => $required . '|numeric|min:0|max:9999999999.99',

            'joining_date' => $required . '|date_format:Y-m-d',

            'status' => $required . '|in:Active,Inactive',

            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'remove_profile_image' => 'nullable|boolean',
        ]);

        unset(
            $validated['profile_image'],
            $validated['remove_profile_image']
        );

        $oldImage = $employee->profile_image;

        $newImage = null;

        try {

            if ($request->hasFile('profile_image')) {

                $newImage = $request
                    ->file('profile_image')
                    ->store('employees', 'public');

                if (!$newImage) {

                    throw new RuntimeException(
                        'Image upload failed.'
                    );
                }

                $validated['profile_image'] = $newImage;

            } elseif (
                $request->boolean('remove_profile_image')
            ) {

                $validated['profile_image'] = null;
            }

            $employee->update($validated);

        } catch (Throwable $exception) {

            if ($newImage) {
                $this->deleteImage($newImage);
            }

            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Unable to update employee.',
            ], 500);
        }

        if (
            $oldImage &&
            $oldImage !== $employee->profile_image
        ) {
            $this->deleteImage($oldImage);
        }

        $employee->load('department');

        return (new EmployeeResource($employee))
            ->additional([
                'success' => true,
                'message' => 'Employee updated successfully.',
            ]);
    }

    // DELETE: Delete employee

    public function destroy(Employee $employee)
    {
        $imagePath = $employee->profile_image;

        $employee->delete();

        if ($imagePath) {
            $this->deleteImage($imagePath);
        }

        return response()->json([
            'success' => true,
            'message' => 'Employee deleted successfully.',
        ], 200);
    }

    // Remove unused profile images

    private function deleteImage(string $path): void
    {
        try {

            if (!Storage::disk('public')->delete($path)) {

                report(new RuntimeException(
                    'Unable to delete image: ' . $path
                ));
            }

        } catch (Throwable $exception) {

            report($exception);
        }
    }
}