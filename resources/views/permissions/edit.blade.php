@extends('layouts.app')

@section('title', 'Edit Permissions')

@section('content')
<link rel="stylesheet" href="{{ asset('css/employees.css') }}">
<link rel="stylesheet" href="{{ asset('css/forms.css') }}">

<div class="management-form-page">
    <a href="{{ route('permissions.index') }}" class="form-back-link">Back to Permissions</a>

    <div class="management-form-heading">
        <h1>Permissions for {{ $user->name }}</h1>
        <p>Enable modules and choose the actions this account can perform.</p>
    </div>

    <form method="POST" action="{{ route('permissions.update', $user) }}" class="edit-profile-card" style="display:block; padding:25px;">
        @csrf
        @method('PUT')

        @error('modules')
            <p class="management-field-error">{{ $message }}</p>
        @enderror
        @error('modules.*.id')
            <p class="management-field-error">{{ $message }}</p>
        @enderror

        <div class="directory-table-wrapper">
            <table class="directory-table">
                <thead>
                    <tr>
                        <th style="text-align:center;">ENABLE</th>
                        <th>MODULE</th>
                        <th style="text-align:center;">READ</th>
                        <th style="text-align:center;">EDIT</th>
                        <th style="text-align:center;">DELETE</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($modules as $module)
                        @php($state = old('modules.'.$module->id, $moduleStates[$module->id]))
                        @php($state = is_array($state) ? $state : $moduleStates[$module->id])
                        <tr data-permission-row>
                            <td style="text-align:center;">
                                <input type="hidden" name="modules[{{ $module->id }}][id]" value="{{ $module->id }}">
                                <input type="checkbox" name="modules[{{ $module->id }}][enabled]" value="1" data-module-toggle aria-label="Enable {{ $module->label }}" @checked(filter_var($state['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN))>
                            </td>
                            <td>{{ $module->label }}</td>
                            <td style="text-align:center;">
                                <input type="checkbox" name="modules[{{ $module->id }}][can_read]" value="1" data-module-action aria-label="Read {{ $module->label }}" @checked(filter_var($state['can_read'] ?? false, FILTER_VALIDATE_BOOLEAN))>
                            </td>
                            <td style="text-align:center;">
                                <input type="checkbox" name="modules[{{ $module->id }}][can_edit]" value="1" data-module-action aria-label="Edit {{ $module->label }}" @checked(filter_var($state['can_edit'] ?? false, FILTER_VALIDATE_BOOLEAN))>
                            </td>
                            <td style="text-align:center;">
                                <input type="checkbox" name="modules[{{ $module->id }}][can_delete]" value="1" data-module-action aria-label="Delete {{ $module->label }}" @checked(filter_var($state['can_delete'] ?? false, FILTER_VALIDATE_BOOLEAN))>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @error('modules.*.can_read')<p class="management-field-error">{{ $message }}</p>@enderror
        @error('modules.*.can_edit')<p class="management-field-error">{{ $message }}</p>@enderror
        @error('modules.*.can_delete')<p class="management-field-error">{{ $message }}</p>@enderror

        <div style="display:flex; gap:12px; margin-top:22px;">
            <button type="submit" class="management-submit">Save Permissions</button>
            <a href="{{ route('permissions.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('[data-permission-row]').forEach((row) => {
        const moduleToggle = row.querySelector('[data-module-toggle]');
        const actionToggles = row.querySelectorAll('[data-module-action]');

        const updateActionState = () => {
            actionToggles.forEach((actionToggle) => {
                if (!moduleToggle.checked) {
                    actionToggle.checked = false;
                }

                actionToggle.disabled = !moduleToggle.checked;
            });
        };

        moduleToggle.addEventListener('change', updateActionState);
        updateActionState();
    });
</script>
@endsection
