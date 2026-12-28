<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class EmployeeController extends Controller
{
    public function __construct(private AuditLogger $auditLogger) {}

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
            'department_id' => 'nullable|integer|exists:departments,id',
            'status' => 'nullable|in:Active,Inactive',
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
            $query->where('department_id', $filters['department_id']);
        }

        if ($request->filled('status')) {
            $query->where('status', $filters['status']);
        }

        $employees = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();

        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'Active')->count();
        $inactiveEmployees = Employee::where('status', 'Inactive')->count();

        return view('employees.index', compact(
            'employees',
            'departments',
            'totalEmployees',
            'activeEmployees',
            'inactiveEmployees'
        ));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();

        return view('employees.create', compact('departments'));
    }

    // VIEW EMPLOYEE DETAILS
    public function show(Employee $employee)
    {
        $employee->load('department');

        return view('employees.show', compact('employee'));
    }

    // CREATE EMPLOYEE AND LOGIN ACCOUNT
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:employees,email',
                'unique:users,email',
            ],

            'phone' => 'required|string|max:20',
            'designation' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0|max:9999999999.99',
            'joining_date' => 'required|date',
            'status' => 'required|in:Active,Inactive',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;

        try {
            if ($request->hasFile('profile_image')) {
                $imagePath = $request
                    ->file('profile_image')
                    ->store('employees', 'public');

                if (! $imagePath) {
                    throw new RuntimeException('Image upload failed.');
                }
            }

            DB::transaction(function () use ($validated, $imagePath, $request) {

                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make(config('app.employee_default_password')),
                    'role' => 'employee',
                ]);

                $employee = Employee::create([
                    'user_id' => $user->id,
                    'department_id' => $validated['department_id'],
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'designation' => $validated['designation'],
                    'salary' => $validated['salary'],
                    'joining_date' => $validated['joining_date'],
                    'status' => $validated['status'],
                    'profile_image' => $imagePath,
                ]);

                $this->auditLogger->created(
                    $request->user(),
                    'employee.created',
                    'Created employee record #'.$employee->id,
                    $employee,
                    $employee,
                    $employee->only([
                        'name',
                        'email',
                        'phone',
                        'department_id',
                        'designation',
                        'salary',
                        'joining_date',
                        'status',
                    ])
                );
            });

        } catch (Throwable $exception) {
            if ($imagePath) {
                $this->deleteImage($imagePath);
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'employee' => 'Unable to create employee account. Please try again.',
                ]);
        }

        $setupLinkSent = false;

        try {
            $setupLinkSent = Password::sendResetLink([
                'email' => $validated['email'],
            ]) === Password::RESET_LINK_SENT;
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->route('employees.index')
            ->with('success', $setupLinkSent
                ? 'Employee created. A password setup link was sent to the employee.'
                : 'Employee created. Use the password reset action to send a setup link.');
    }

    // EDIT EMPLOYEE
    public function edit(Employee $employee)
    {
        $departments = Department::orderBy('name')->get();

        return view('employees.edit', compact(
            'employee',
            'departments'
        ));
    }

    // UPDATE EMPLOYEE AND LINKED USER
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                Rule::unique('employees', 'email')->ignore($employee->id),
                Rule::unique('users', 'email')->ignore($employee->user_id),
            ],

            'phone' => 'required|string|max:20',
            'designation' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0|max:9999999999.99',
            'joining_date' => 'required|date',
            'status' => 'required|in:Active,Inactive',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_profile_image' => 'nullable|boolean',
        ]);

        $oldImage = $employee->profile_image;
        $newImage = null;
        $auditFields = [
            'name',
            'email',
            'phone',
            'department_id',
            'designation',
            'salary',
            'joining_date',
            'status',
        ];
        $before = $employee->only($auditFields);

        try {
            if ($request->hasFile('profile_image')) {
                $newImage = $request
                    ->file('profile_image')
                    ->store('employees', 'public');

                if (! $newImage) {
                    throw new RuntimeException('Image upload failed.');
                }
            }

            DB::transaction(function () use (
                $validated,
                $employee,
                $newImage,
                $request,
                $auditFields,
                $before
            ) {
                $employee->department_id = $validated['department_id'];
                $employee->name = $validated['name'];
                $employee->email = $validated['email'];
                $employee->phone = $validated['phone'];
                $employee->designation = $validated['designation'];
                $employee->salary = $validated['salary'];
                $employee->joining_date = $validated['joining_date'];
                $employee->status = $validated['status'];

                if ($newImage) {
                    $employee->profile_image = $newImage;
                } elseif ($request->boolean('remove_profile_image')) {
                    $employee->profile_image = null;
                }

                $employee->save();

                if ($employee->user_id) {
                    $user = User::find($employee->user_id);

                    if ($user) {
                        $user->update([
                            'name' => $validated['name'],
                            'email' => $validated['email'],
                        ]);
                    }
                }

                $this->auditLogger->updated(
                    $request->user(),
                    'employee.updated',
                    'Updated employee record #'.$employee->id,
                    $employee,
                    $employee,
                    $before,
                    $employee->only($auditFields)
                );
            });

        } catch (Throwable $exception) {
            if ($newImage) {
                $this->deleteImage($newImage);
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'employee' => 'Unable to update employee. Please try again.',
                ]);
        }

        if ($oldImage && $oldImage !== $employee->profile_image) {
            $this->deleteImage($oldImage);
        }

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    // RESET PASSWORD FOR ONE PARTICULAR EMPLOYEE
    public function resetPassword(Request $request, Employee $employee): RedirectResponse
    {
        $user = $employee->user;
        abort_if(! $user || $user->email !== $employee->email, 409);

        try {
            $status = Password::sendResetLink(['email' => $user->email]);

            if ($status !== Password::RESET_LINK_SENT) {
                return back()->withErrors([
                    'password_reset' => __($status),
                ]);
            }

            $this->auditLogger->record(
                $request->user(),
                'account.password_reset_link_sent',
                'Sent a password setup link to employee account #'.$user->id,
                $employee,
                $user
            );

        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'password_reset' => 'Unable to reset this employee password. Please try again.',
            ]);
        }

        return back()->with(
            'success',
            'A password reset link was sent to '.$employee->email.'.'
        );
    }

    public function updateRole(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['employee', 'hr'])],
        ]);

        abort_if(! $employee->user_id, 409, 'This employee has no login account.');
        abort_if($employee->user_id === $request->user()->id, 409);

        DB::transaction(function () use ($request, $employee, $validated): void {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($employee->user_id);
            $before = ['role' => $user->role];
            $user->update(['role' => $validated['role']]);

            $this->auditLogger->updated(
                $request->user(),
                'access.role.updated',
                'Updated account access role for employee #'.$employee->id,
                $employee,
                $user,
                $before,
                ['role' => $user->role]
            );
        });

        return back()->with('success', 'Employee access role updated.');
    }

    // DELETE EMPLOYEE AND LINKED LOGIN ACCOUNT
    public function destroy(Request $request, Employee $employee): RedirectResponse
    {
        $imagePath = $employee->profile_image;
        $userId = $employee->user_id;

        try {
            DB::transaction(function () use ($request, $employee, $userId) {
                $this->auditLogger->record(
                    $request->user(),
                    'employee.deleted',
                    'Deleted employee record #'.$employee->id,
                    $employee,
                    $employee
                );

                $employee->delete();

                if ($userId) {
                    User::where('id', $userId)->delete();
                }
            });

        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'employee' => 'Unable to delete employee. Please try again.',
            ]);
        }

        if ($imagePath) {
            $this->deleteImage($imagePath);
        }

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee and login account deleted successfully.');
    }

    // DELETE PROFILE IMAGE
    private function deleteImage(string $path): void
    {
        try {
            if (! Storage::disk('public')->delete($path)) {
                report(new RuntimeException(
                    'Unable to delete employee image: '.$path
                ));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
