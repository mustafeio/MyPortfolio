
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Skill | Mustafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white min-h-screen">

<div class="max-w-3xl mx-auto p-6">

    <a href="{{ route('admin.skills.index') }}"
       class="inline-flex items-center gap-2 bg-slate-800 hover:bg-blue-600 text-white px-5 py-2 rounded-lg transition duration-200 font-medium">
       ← Back to Skills</a>

    <h1 class="text-3xl font-bold mt-6 mb-2">Edit Skill</h1>
    <p class="text-slate-400 mb-8">Update your skill information.</p>

    @if($errors->any())
        <div class="bg-red-900/40 border border-red-700 text-red-300 p-4 rounded-lg mb-5">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.skills.update', $skill) }}"
          method="POST"
          class="bg-slate-900 border border-slate-800 rounded-xl p-6 space-y-5">

        @csrf
        @method('PUT')

        <div>
            <label class="block mb-2 text-sm">Skill Name *</label>
            <input type="text" name="name"
                   value="{{ old('name', $skill->name) }}"
                   required
                   class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 text-sm">Category *</label>
            <input type="text" name="category"
                   value="{{ old('category', $skill->category) }}"
                   required
                   class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 text-sm">Proficiency *</label>
            <select name="proficiency" required
                    class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3">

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
                   class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3">
        </div>

        <div>
            <label class="block mb-2 text-sm">Description</label>
            <textarea name="description" rows="4"
                      class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3">{{ old('description', $skill->description) }}</textarea>
        </div>

        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold">
            Update Skill
        </button>

    </form>
</div>

</body>
</html>
