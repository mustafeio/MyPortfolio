
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project | Mustafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white min-h-screen">

    <div class="max-w-4xl mx-auto p-8">

        <a href="{{ route('admin.projects.index') }}"
           class="inline-flex items-center gap-2 bg-slate-800 hover:bg-blue-600 text-white px-5 py-2 rounded-lg transition duration-200 font-medium">
            &larr; Back to Projects
        </a>

        <h1 class="text-3xl font-bold mt-6 mb-2">Edit Project</h1>
        <p class="text-slate-400 mb-8">Update your project information.</p>

        <form method="POST"
              action="{{ route('admin.projects.update', $project) }}"
              enctype="multipart/form-data"
              class="bg-slate-900 border border-slate-800 rounded-xl p-8 space-y-6">

            @csrf
            @method('PUT')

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
                       value="{{ old('title', $project->title) }}"
                       required
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">Description *</label>
                <textarea name="description" rows="5" required
                          class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">{{ old('description', $project->description) }}</textarea>
            </div>

            <div>
                <label class="block mb-2 text-slate-300">Technologies</label>
                <input type="text" name="technologies"
                       value="{{ old('technologies', $project->technologies) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">Project Image</label>

                @if ($project->image)
                    <img src="{{ asset('storage/' . $project->image) }}"
                         alt="Current project image"
                         class="w-40 h-28 object-cover rounded-lg mb-3">
                @endif

                <input type="file" name="image" accept="image/*"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
                <p class="text-xs text-slate-500 mt-2">
                    Leave empty to keep the current image.
                </p>
            </div>

            <div>
                <label class="block mb-2 text-slate-300">GitHub URL</label>
                <input type="url" name="github_url"
                       value="{{ old('github_url', $project->github_url) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">Live Demo URL</label>
                <input type="url" name="demo_url"
                       value="{{ old('demo_url', $project->demo_url) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">Project Status</label>
                <select name="status"
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
                    <option value="in_progress" @selected(old('status', $project->status) === 'in_progress')>
                        In Progress
                    </option>
                    <option value="completed" @selected(old('status', $project->status) === 'completed')>
                        Completed
                    </option>
                </select>
            </div>

            <div>
                <label class="flex items-center gap-3 text-slate-300">
                    <input type="checkbox" name="is_featured" value="1"
                           @checked(old('is_featured', $project->is_featured))
                           class="rounded bg-slate-800 border-slate-600">
                    Feature this project on my portfolio
                </label>
            </div>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold">
                Update Project
            </button>

        </form>
    </div>

</body>
</html>
