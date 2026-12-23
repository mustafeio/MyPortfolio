@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('content')
<div class="max-w-7xl">


        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="font-display text-3xl font-bold">Manage Projects</h1>
                <p class="text-mist mt-2">
                    Add, edit and manage your portfolio projects.
                </p>
            </div>

            <a href="{{ route('admin.projects.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-signal text-night hover:bg-ink px-5 py-3 rounded-lg font-semibold transition">
                <span>+</span>
                Add New Project
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-ok/10 border border-ok/30 text-ok px-5 py-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Messages -->
        @if($errors->any())
            <div class="bg-bad/10 border border-bad/40 text-bad px-5 py-4 rounded-lg mb-6">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Projects Table -->
        <div class="bg-panel border border-line/50 rounded-xl overflow-hidden">

            <div class="px-6 py-5 border-b border-line/50">
                <h2 class="text-lg font-semibold">All Projects</h2>
                <p class="text-sm text-mist mt-1">
                    Total projects: {{ $projects->count() }}
                </p>
            </div>

            @if($projects->count() > 0)

                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead class="bg-device text-mist text-sm">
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

                        <tbody class="divide-y divide-line/40">

                            @foreach($projects as $project)
                                <tr class="hover:bg-device/60 transition">

                                    <!-- Image -->
                                    <td class="px-6 py-4">
                                        @if($project->image)
                                            <img src="{{ asset('storage/' . $project->image) }}"
                                                 alt="{{ $project->title }}"
                                                 class="w-14 h-14 object-cover rounded-lg">
                                        @else
                                            <div class="w-14 h-14 bg-device rounded-lg flex items-center justify-center">
                                                <span class="text-mist text-xs">No image</span>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Title -->
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-ink">
                                            {{ $project->title }}
                                        </p>
                                        <p class="text-xs text-mist mt-1">
                                            {{ Str::limit($project->description, 55) }}
                                        </p>
                                    </td>

                                    <!-- Technologies -->
                                    <td class="px-6 py-4 text-sm text-ink">
                                        {{ Str::limit($project->technologies, 35) ?: '—' }}
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4">
                                        @if($project->status === 'completed')
                                            <span class="px-3 py-1 rounded-full text-xs whitespace-nowrap bg-ok/10 text-ok">
                                                Completed
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs whitespace-nowrap bg-warn/10 text-warn">
                                                In Progress
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Featured -->
                                    <td class="px-6 py-4">
                                        @if($project->is_featured)
                                            <span class="text-signal text-sm">★ Featured</span>
                                        @else
                                            <span class="text-mist text-sm">No</span>
                                        @endif
                                    </td>

                                    <!-- Date -->
                                    <td class="px-6 py-4 text-sm text-mist">
                                        {{ $project->created_at->format('M d, Y') }}
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-3">

                                            <a href="{{ route('admin.projects.edit', $project) }}"
                                               class="text-signal hover:text-ink font-medium text-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.projects.destroy', $project) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this project?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-bad hover:text-ink font-medium text-sm">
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
                    <h3 class="text-xl font-semibold">No Projects Yet</h3>
                    <p class="text-mist mt-2">
                        Start by adding your first portfolio project.
                    </p>

                    <a href="{{ route('admin.projects.create') }}"
                       class="inline-block mt-5 bg-signal text-night hover:bg-ink px-5 py-3 rounded-lg font-semibold transition">
                        Add Your First Project
                    </a>
                </div>

            @endif

        </div>

    </div>
@endsection
