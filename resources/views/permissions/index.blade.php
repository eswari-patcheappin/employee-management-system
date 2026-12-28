@extends('layouts.app')

@section('title', 'Permissions')

@section('content')
<link rel="stylesheet" href="{{ asset('css/employees.css') }}">
<div>
    <div class="directory-heading">
        <div>
            <h1>Permissions</h1>
            <p>Manage module access for PeopleHub accounts.</p>
        </div>
    </div>

    <div class="directory-table-wrapper">
        <table class="directory-table">
            <thead><tr><th>USER</th><th>EMAIL</th><th>ACCESS</th><th>ACTIONS</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if ($user->role === 'admin')
                                <span class="status-badge status-active">All Modules</span>
                            @else
                                {{ $user->permissions->pluck('label')->join(', ') ?: 'No modules assigned' }}
                            @endif
                        </td>
                        <td>
                            @if ($user->role !== 'admin')
                                <a href="{{ route('permissions.edit', $user) }}" class="icon-action edit-action" title="Edit permissions" aria-label="Edit permissions for {{ $user->name }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
                                    </svg>
                                </a>
                            @else
                                <span>Protected</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No accounts found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
