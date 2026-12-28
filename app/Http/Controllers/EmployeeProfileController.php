<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class EmployeeProfileController extends Controller
{
    public function __construct(private AuditLogger $auditLogger) {}

    private function getEmployee(): Employee
    {
        $user = auth()->user();

        abort_unless(in_array($user->role, ['employee', 'hr'], true), 403);

        $employee = $user->employee;

        if (! $employee) {
            abort(404, 'Employee profile not found.');
        }

        return $employee;
    }

    public function index(): View
    {
        $employee = $this->getEmployee();

        return view('profile.index', compact('employee'));
    }

    // Display Edit My Profile page
    public function editProfile()
    {
        $employee = $this->getEmployee();

        return view('profile.edit', compact('employee'));
    }

    // Update personal information
    public function updateProfile(Request $request)
    {
        $employee = $this->getEmployee();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        DB::transaction(function () use ($request, $employee, $validated): void {
            $before = $employee->only(['name', 'phone']);
            $employee->update($validated);

            $user = $employee->user;

            if ($user) {
                $user->update([
                    'name' => $employee->name,
                    'email' => $employee->email,
                ]);
            }

            $this->auditLogger->updated(
                $request->user(),
                'employee.profile.updated',
                'Updated personal profile details',
                $employee,
                $employee,
                $before,
                $employee->only(['name', 'phone'])
            );
        });

        return redirect()
            ->route('my-profile.index')
            ->with('success', 'Profile updated successfully.');
    }

    // Upload or change profile photo
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $employee = $this->getEmployee();

        $oldImage = $employee->profile_image;
        $newImage = $request->file('profile_image')
            ->store('employees', 'public');

        if (! $newImage) {
            return back()->withErrors([
                'profile_image' => 'Image upload failed.',
            ]);
        }

        try {
            $employee->update([
                'profile_image' => $newImage,
            ]);
        } catch (Throwable $exception) {

            Storage::disk('public')->delete($newImage);

            report($exception);

            return back()->withErrors([
                'profile_image' => 'Unable to update profile photo.',
            ]);
        }

        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('my-profile.index')
            ->with('success', 'Profile photo updated successfully.');
    }

    // Remove profile photo
    public function removePhoto()
    {
        $employee = $this->getEmployee();

        $oldImage = $employee->profile_image;

        $employee->update([
            'profile_image' => null,
        ]);

        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('my-profile.index')
            ->with('success', 'Profile photo removed successfully.');
    }

    // Change employee password
    public function changePassword(Request $request)
    {
        $employee = $this->getEmployee();

        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (! Hash::check(
            $validated['current_password'],
            $user->getAuthPassword()
        )) {
            return back()
                ->withErrors([
                    'current_password' => 'Your current password is incorrect.',
                ]);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('my-profile.index')
            ->with('success', 'Password changed successfully.');
    }
}
