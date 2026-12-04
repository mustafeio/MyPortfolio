
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects | Mustafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white min-h-screen">

    <div class="max-w-7xl mx-auto px-6 py-8">

        <!-- Back to Dashboard Button -->
        <div class="mb-8">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center gap-2 bg-slate-800 hover:bg-blue-600 text-white px-5 py-2 rounded-lg transition duration-200 font-medium">
                <span>&larr;</span>
                Back to Dashboard
            </a>
        </div>

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <p class="text-blue-400 text-sm font-semibold uppercase tracking-wider">
                    Admin Panel
                </p>
                <h1 class="text-3xl font-bold mt-2">Manage Projects</h1>
                <p class="text-slate-400 mt-2">
                    Add, edit and manage your portfolio projects.
                </p>
            </div>

            <a href="{{ route('admin.projects.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 px-5 py-3 rounded-lg font-semibold transition">
                <span>+</span>
                Add New Project
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-5 py-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Messages -->
        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-5 py-4 rounded-lg mb-6">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Projects Table -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">

            <div class="px-6 py-5 border-b border-slate-800">
                <h2 class="text-lg font-semibold">All Projects</h2>
                <p class="text-sm text-slate-400 mt-1">
                    Total projects: {{ $projects->count() }}
                </p>
            </div>

            @if($projects->count() > 0)

                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead class="bg-slate-800/70 text-slate-400 text-sm">
                            <tr>
                                <th class="px-6 py-4">Image</th>
                                <th class="px-6 py-4">Project</th>
                                <th class="px-6 py-4">Technologies</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Featured</th>
                                <th class="px-6 py-4">Created</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-800">

                            @foreach($projects as $project)
                                <tr class="hover:bg-slate-800/40 transition">

                                    <!-- Image -->
                                    <td class="px-6 py-4">
                                        @if($project->image)
                                            <img src="{{ asset('storage/' . $project->image) }}"
                                                 alt="{{ $project->title }}"
                                                 class="w-14 h-14 object-cover rounded-lg">
                                        @else
                                            <div class="w-14 h-14 bg-slate-800 rounded-lg flex items-center justify-center">
                                                <span class="text-slate-500 text-xs">No image</span>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Title -->
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-white">
                                            {{ $project->title }}
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            {{ Str::limit($project->description, 55) }}
                                        </p>
                                    </td>

                                    <!-- Technologies -->
                                    <td class="px-6 py-4 text-sm text-slate-300">
                                        {{ Str::limit($project->technologies, 35) ?: '—' }}
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4">
                                        @if($project->status === 'completed')
                                            <span class="px-3 py-1 rounded-full text-xs bg-green-500/10 text-green-400">
                                                Completed
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs bg-yellow-500/10 text-yellow-400">
                                                In Progress
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Featured -->
                                    <td class="px-6 py-4">
                                        @if($project->is_featured)
                                            <span class="text-blue-400 text-sm">★ Featured</span>
                                        @else
                                            <span class="text-slate-500 text-sm">No</span>
                                        @endif
                                    </td>

                                    <!-- Date -->
                                    <td class="px-6 py-4 text-sm text-slate-400">
                                        {{ $project->created_at->format('M d, Y') }}
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-3">

                                            <a href="{{ route('admin.projects.edit', $project) }}"
                                               class="text-blue-400 hover:text-blue-300 font-medium text-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.projects.destroy', $project) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this project?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-400 hover:text-red-300 font-medium text-sm">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

            @else

                <div class="text-center py-16">
                    <div class="text-4xl mb-4">📁</div>
                    <h3 class="text-xl font-semibold">No Projects Yet</h3>
                    <p class="text-slate-400 mt-2">
                        Start by adding your first portfolio project.
                    </p>

                    <a href="{{ route('admin.projects.create') }}"
                       class="inline-block mt-5 bg-blue-600 hover:bg-blue-700 px-5 py-3 rounded-lg font-semibold transition">
                        Add Your First Project
                    </a>
                </div>

            @endif

        </div>

    </div>

</body>
</html>
