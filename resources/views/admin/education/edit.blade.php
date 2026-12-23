@extends('layouts.admin')

@section('title', 'Edit Education')

@section('content')
<div class="max-w-3xl">

    <a href="{{ route('admin.education.index') }}"
       class="inline-flex items-center gap-2 bg-device hover:bg-line text-ink px-5 py-2 rounded-lg transition duration-200 font-medium">
        Back to Education
    </a>

    <h1 class="font-display text-3xl font-bold mt-6 mb-2">Edit Education</h1>

    <p class="text-mist mb-8">
        Update your academic information.
    </p>

    @if($errors->any())
        <div class="bg-bad/10 border border-bad/40 text-bad p-4 rounded-lg mb-5">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.education.update', $education) }}"
          method="POST"
          class="bg-panel border border-line/50 rounded-xl p-6 space-y-5">

        @csrf
        @method('PUT')

        <div>
            <label class="block mb-2 text-sm">Institution Name *</label>
            <input type="text" name="institution"
                   value="{{ old('institution', $education->institution) }}"
                   required
                   class="w-full bg-night border border-line rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 text-sm">Qualification *</label>
            <input type="text" name="qualification"
                   value="{{ old('qualification', $education->qualification) }}"
                   required
                   class="w-full bg-night border border-line rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 text-sm">Field of Study</label>
            <input type="text" name="field_of_study"
                   value="{{ old('field_of_study', $education->field_of_study) }}"
                   class="w-full bg-night border border-line rounded-lg p-3">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block mb-2 text-sm">Start Date</label>
                <input type="date" name="start_date"
                       value="{{ old('start_date', $education->start_date ? \Carbon\Carbon::parse($education->start_date)->format('Y-m-d') : '') }}"
                       class="w-full bg-night border border-line rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 text-sm">End Date</label>
                <input type="date" name="end_date"
                       value="{{ old('end_date', $education->end_date ? \Carbon\Carbon::parse($education->end_date)->format('Y-m-d') : '') }}"
                       class="w-full bg-night border border-line rounded-lg p-3">
            </div>
        </div>

        <div>
            <label class="block mb-2 text-sm">Status *</label>
            <select name="status" required
                    class="w-full bg-night border border-line rounded-lg p-3">

                <option value="studying"
                    {{ old('status', $education->status) === 'studying' ? 'selected' : '' }}>
                    Currently Studying
                </option>

                <option value="completed"
                    {{ old('status', $education->status) === 'completed' ? 'selected' : '' }}>
                    Completed
                </option>
            </select>
        </div>

        <div>
            <label class="block mb-2 text-sm">Description</label>
            <textarea name="description" rows="4"
                      class="w-full bg-night border border-line rounded-lg p-3">{{ old('description', $education->description) }}</textarea>
        </div>

        <button type="submit"
                class="bg-signal text-night hover:bg-ink px-6 py-3 rounded-lg font-semibold">
            Update Education
        </button>

    </form>
</div>
@endsection
