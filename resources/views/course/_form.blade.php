
@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input
    name="name"
    label="Course Name"
    :value="$course->name"
    placeholder="e.g. Advanced Full Stack Development"
    required
/>

<x-form-textarea
    name="description"
    label="Course Description"
    :value="$course->description"
    placeholder="Describe the course and what students will learn..."
    rows="4"
/>

<div class="form-grid">

    <x-form-input
        name="duration"
        label="Duration (weeks)"
        type="number"
        min="1"
        :value="$course->duration"
        placeholder="e.g. 12"
        required
    />

    <x-form-input
        name="fee"
        label="Course Fee"
        type="number"
        step="0.01"
        min="0"
        :value="$course->fee"
        placeholder="e.g. 15000"
        required
    />

</div>

<div class="form-group">
    <label for="difficulty">Difficulty Level</label>

    <select
        id="difficulty"
        name="difficulty"
        class="form-control"
        required
    >
        <option value="">Select difficulty</option>

        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option
                value="{{ $level }}"
                @selected(old('difficulty', $course->difficulty) === $level)
            >
                {{ $level }}
            </option>
        @endforeach
    </select>

    @error('difficulty')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="active-toggle">
    <div>
        <strong>Course Availability</strong>
        <p>Allow this course to be available as an active course.</p>
    </div>

    <div class="toggle-control">
        <input type="hidden" name="is_active" value="0">

        <input
            type="checkbox"
            id="is_active"
            name="is_active"
            value="1"
            @checked(old('is_active', $course->is_active))
        >

        <label for="is_active">Active</label>
    </div>
</div>
