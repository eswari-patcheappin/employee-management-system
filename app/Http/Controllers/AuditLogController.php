<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'category' => ['nullable', Rule::in(['employees', 'access', 'leave', 'accounts'])],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = AuditLog::query()
            ->with(['actor', 'employee'])
            ->latest('created_at');

        if (! empty($filters['category'])) {
            $prefix = match ($filters['category']) {
                'employees' => 'employee.%',
                'access' => 'access.%',
                'leave' => 'leave.%',
                'accounts' => 'account.%',
            };

            $query->where('event', 'like', $prefix);
        }

        if (! empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        if (! empty($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        return view('audit-logs.index', [
            'auditLogs' => $query->paginate(30)->withQueryString(),
            'filters' => $filters,
            'categories' => [
                'employees' => 'Employee records',
                'access' => 'Access roles',
                'leave' => 'Leave activity',
                'accounts' => 'Account security',
            ],
        ]);
    }
}
