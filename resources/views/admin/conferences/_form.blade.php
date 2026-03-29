<div class="mb-3">
    <label class="form-label">{{ __('messages.title') }}</label>
    <input class="form-control" name="title" value="{{ old('title', $conference->title) }}">
</div>
<div class="mb-3">
    <label class="form-label">{{ __('messages.description') }}</label>
    <textarea class="form-control" name="description" rows="4">{{ old('description', $conference->description) }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">{{ __('messages.speakers') }}</label>
    <input class="form-control" name="speakers" value="{{ old('speakers', $conference->speakers) }}">
</div>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.date') }}</label>
        <input class="form-control" type="date" name="conference_date" value="{{ old('conference_date', optional($conference->conference_date)->format('Y-m-d')) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.time') }}</label>
        <input class="form-control" type="time" name="conference_time" value="{{ old('conference_time', $conference->conference_time ? \Illuminate\Support\Str::substr($conference->conference_time, 0, 5) : '') }}">
    </div>
</div>
<div class="row g-3 mt-1">
    <div class="col-md-8">
        <label class="form-label">{{ __('messages.address') }}</label>
        <input class="form-control" name="address" value="{{ old('address', $conference->address) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">{{ __('messages.city') }}</label>
        <input class="form-control" name="city" value="{{ old('city', $conference->city) }}">
    </div>
</div>
<div class="mt-3">
    <label class="form-label">{{ __('messages.capacity') }}</label>
    <input class="form-control" type="number" min="1" name="capacity" value="{{ old('capacity', $conference->capacity) }}">
</div>
