
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Project | Mustafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white min-h-screen">

    <div class="max-w-4xl mx-auto p-8">

        <div class="mb-8">
            <a href="{{ route('admin.projects.index') }}"
               class="text-blue-400 hover:text-blue-300">
                &larr; Back to Projects
            </a>

            <h1 class="text-3xl font-bold mt-5">Add New Project</h1>
            <p class="text-slate-400 mt-2">
                Enter the details of your portfolio project.
            </p>
        </div>

        <form method="POST"
              action="{{ route('admin.projects.store') }}"
              enctype="multipart/form-data"
              class="bg-slate-900 border border-slate-800 rounded-xl p-8 space-y-6">

            @csrf

            @if ($errors->any())
                <div class="bg-red-900/30 border border-red-700 p-4 rounded-lg">
                    @foreach ($errors->all() as $error)
                        <p class="text-red-300">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                <label class="block mb-2 text-slate-300">Project Title *</label>
                <input type="text" name="title"
                       value="{{ old('title') }}"
                       required
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">Description *</label>
                <textarea name="description" rows="5" required
                          class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Technologies
                </label>
                <input type="text" name="technologies"
                       value="{{ old('technologies') }}"
                       placeholder="Laravel, PHP, MySQL, HTML, CSS"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">

                <p class="text-xs text-slate-500 mt-2">
                    Separate technologies with commas.
                </p>
            </div>

            <div>
                <label class="block mb-2 text-slate-300">Project Image</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">GitHub URL</label>
                <input type="url" name="github_url"
                       value="{{ old('github_url') }}"
                       placeholder="https://github.com/username/project"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">Live Demo URL</label>
                <input type="url" name="demo_url"
                       value="{{ old('demo_url') }}"
                       placeholder="https://example.com"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">Project Status</label>
                <select name="status"
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

            <div>
                <label class="flex items-center gap-3 text-slate-300">
                    <input type="checkbox" name="is_featured" value="1"
                           class="rounded bg-slate-800 border-slate-600">
                    Feature this project on my portfolio
                </label>
            </div>

            <div class="flex gap-4">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold">
                    Save Project
                </button>

                <a href="{{ route('admin.projects.index') }}"
                   class="bg-slate-700 hover:bg-slate-600 px-6 py-3 rounded-lg">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</body>
</html>
