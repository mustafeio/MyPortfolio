@extends('layouts.admin')

@section('title', 'Add Project')

@section('content')
<div class="max-w-4xl">

        <div class="mb-8">
            <a href="{{ route('admin.projects.index') }}"
               class="text-signal hover:text-ink">
                Back to Projects
            </a>

            <h1 class="font-display text-3xl font-bold mt-5">Add New Project</h1>
            <p class="text-mist mt-2">
                Enter the details of your portfolio project.
            </p>
        </div>

        <form method="POST"
              action="{{ route('admin.projects.store') }}"
              enctype="multipart/form-data"
              class="bg-panel border border-line/50 rounded-xl p-8 space-y-6">

            @csrf

            @if ($errors->any())
                <div class="bg-bad/10 border border-bad/40 p-4 rounded-lg">
                    @foreach ($errors->all() as $error)
                        <p class="text-bad">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                <label class="block mb-2 text-ink">Project Title *</label>
                <input type="text" name="title"
                       value="{{ old('title') }}"
                       required
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">Description *</label>
                <textarea name="description" rows="5" required
                          class="w-full bg-night border border-line rounded-lg p-3 text-ink">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Technologies
                </label>
                <input type="text" name="technologies"
                       value="{{ old('technologies') }}"
                       placeholder="Laravel, PHP, MySQL, HTML, CSS"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">

                <p class="text-sm text-mist mt-2">
                    Separate technologies with commas.
                </p>
            </div>

            <div>
                <label class="block mb-2 text-ink">Project Image</label>
                <input type="file" name="image" accept="image/*"
                       class="file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-signal file:px-4 file:py-2 file:font-semibold file:text-night w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">GitHub URL</label>
                <input type="url" name="github_url"
                       value="{{ old('github_url') }}"
                       placeholder="https://github.com/username/project"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">Live Demo URL</label>
                <input type="url" name="demo_url"
                       value="{{ old('demo_url') }}"
                       placeholder="https://example.com"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">Project Status</label>
                <select name="status"
                        class="w-full bg-night border border-line rounded-lg p-3 text-ink">
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

            <div>
                <label class="flex items-center gap-3 text-ink">
                    <input type="checkbox" name="is_featured" value="1"
                           class="rounded bg-device border-line">
                    Feature this project on my portfolio
                </label>
            </div>

            <div class="flex gap-4">
                <button type="submit"
                        class="bg-signal text-night hover:bg-ink px-6 py-3 rounded-lg font-semibold">
                    Save Project
                </button>

                <a href="{{ route('admin.projects.index') }}"
                   class="border border-line hover:border-signal hover:text-signal px-6 py-3 rounded-lg">
                    Cancel
                </a>
            </div>

        </form>
    </div>
@endsection
