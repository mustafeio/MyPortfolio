@extends('layouts.admin')

@section('title', 'Add Skill')

@section('content')
<div class="max-w-3xl">

    <a href="{{ route('admin.skills.index') }}"
       class="text-signal hover:underline">Back to Skills</a>

    <h1 class="font-display text-3xl font-bold mt-6 mb-2">Add New Skill</h1>
    <p class="text-mist mb-8">Enter your skill information.</p>

    @if($errors->any())
        <div class="bg-bad/10 border border-bad/40 text-bad p-4 rounded-lg mb-5">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.skills.store') }}"
          method="POST"
          class="bg-panel border border-line/50 rounded-xl p-6 space-y-5">

        @csrf

        <div>
            <label class="block mb-2 text-sm">Skill Name *</label>
            <input type="text" name="name"
                   value="{{ old('name') }}"
                   placeholder="e.g. Python, Networking, Linux"
                   required
                   class="w-full bg-night border border-line rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 text-sm">Category *</label>
            <input type="text" name="category"
                   value="{{ old('category') }}"
                   placeholder="e.g. Programming, Networking, Cybersecurity"
                   required
                   class="w-full bg-night border border-line rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 text-sm">Proficiency *</label>
            <select name="proficiency" required
                    class="w-full bg-night border border-line rounded-lg p-3">

                <option value="Beginner" {{ old('proficiency') == 'Beginner' ? 'selected' : '' }}>Beginner</option>
                <option value="Intermediate" {{ old('proficiency') == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                <option value="Advanced" {{ old('proficiency') == 'Advanced' ? 'selected' : '' }}>Advanced</option>
                <option value="Expert" {{ old('proficiency') == 'Expert' ? 'selected' : '' }}>Expert</option>
            </select>
        </div>

        <div>
            <label class="block mb-2 text-sm">Display Order *</label>
            <input type="number" name="display_order"
                   value="{{ old('display_order', 0) }}"
                   min="0" required
                   class="w-full bg-night border border-line rounded-lg p-3">

            <p class="text-sm text-mist mt-2">
                Lower numbers appear first on your portfolio.
            </p>
        </div>

        <div>
            <label class="block mb-2 text-sm">Description</label>
            <textarea name="description" rows="4"
                      placeholder="Briefly describe your experience with this skill..."
                      class="w-full bg-night border border-line rounded-lg p-3">{{ old('description') }}</textarea>
        </div>

        <button type="submit"
                class="bg-signal text-night hover:bg-ink px-6 py-3 rounded-lg font-semibold">
            Save Skill
        </button>

    </form>
</div>
@endsection
