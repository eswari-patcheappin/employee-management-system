@if($errors->any())
    <div class="holiday-validation" role="alert">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form class="holiday-form"
      action="{{ isset($companyHoliday)
        ? route('company-holidays.update', $companyHoliday)
        : route('company-holidays.store') }}"
      method="POST">
    @csrf
    @isset($companyHoliday)
        @method('PUT')
    @endisset

    <label for="name">Holiday name</label>
    <input id="name" name="name" type="text" maxlength="160"
           value="{{ old('name', $companyHoliday->name ?? '') }}" required>

    <label for="date">Date</label>
    <input id="date" name="date" type="date"
           value="{{ old('date', isset($companyHoliday) ? $companyHoliday->date->format('Y-m-d') : '') }}"
           required>

    <label for="description">Description <span>Optional</span></label>
    <textarea id="description" name="description" rows="3" maxlength="500">{{ old('description', $companyHoliday->description ?? '') }}</textarea>

    <div class="holiday-form-actions">
        <a class="holiday-secondary-button" href="{{ route('company-holidays.index') }}">Cancel</a>
        <button class="holiday-primary-button" type="submit">
            {{ isset($companyHoliday) ? 'Save Changes' : 'Add Holiday' }}
        </button>
    </div>
</form>