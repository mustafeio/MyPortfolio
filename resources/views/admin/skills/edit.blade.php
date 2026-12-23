@extends('layouts.admin')

@section('title', 'Edit Skill')

@section('content')
<div class="max-w-3xl">

    <a href="{{ route('admin.skills.index') }}"
       class="inline-flex items-center gap-2 bg-device hover:bg-line text-ink px-5 py-2 rounded-lg transition duration-200 font-medium">
       Back to Skills</a>

    <h1 class="font-display text-3xl font-bold mt-6 mb-2">Edit Skill</h1>
    <p class="text-mist mb-8">Update your skill information.</p>

    @if($errors->any())
        <div class="bg-bad/10 border border-bad/40 text-bad p-4 rounded-lg mb-5">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.skills.update', $skill) }}"
          method="POST"
          class="bg-panel border border-line/50 rounded-xl p-6 space-y-5">

        @csrf
        @method('PUT')

        <div>
            <label class="block mb-2 text-sm">Skill Name *</label>
            <input type="text" name="name"
                   value="{{ old('name', $skill->name) }}"
                   required
                   class="w-full bg-night border border-line rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 text-sm">Category *</label>
            <input type="text" name="category"
                   value="{{ old('category', $skill->category) }}"
                   required
                   class="w-full bg-night border border-line rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 text-sm">Proficiency *</label>
            <select name="proficiency" required
                    class="w-full bg-night border border-line rounded-lg p-3">

                @foreach(['Beginner', 'Intermediate', 'Advanced', 'Expert'] as $level)
                    <option value="{{ $level }}"
                        {{ old('proficiency', $skill->proficiency) == $level ? 'selected' : '' }}>
                        {{ $level }}
                    </option>
                @endforeach

            </select>
        </div>

        <div>
            <label class="block mb-2 text-sm">Display Order *</label>
            <input type="number" name="display_order"
                   value="{{ old('display_order', $skill->display_order) }}"
                   min="0" required
                   class="w-full bg-night border border-line rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 text-sm">Description</label>
            <textarea name="description" rows="4"
                      class="w-full bg-night border border-line rounded-lg p-3">{{ old('description', $skill->description) }}</textarea>
        </div>

        <button type="submit"
                class="bg-signal text-night hover:bg-ink px-6 py-3 rounded-lg font-semibold">
            Update Skill
        </button>

    </form>
</div>
@endsection
