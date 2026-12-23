@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<div class="max-w-4xl">

        <a href="{{ route('admin.projects.index') }}"
           class="inline-flex items-center gap-2 bg-device hover:bg-line text-ink px-5 py-2 rounded-lg transition duration-200 font-medium">
            Back to Projects
        </a>

        <h1 class="font-display text-3xl font-bold mt-6 mb-2">Edit Project</h1>
        <p class="text-mist mb-8">Update your project information.</p>

        <form method="POST"
              action="{{ route('admin.projects.update', $project) }}"
              enctype="multipart/form-data"
              class="bg-panel border border-line/50 rounded-xl p-8 space-y-6">

            @csrf
            @method('PUT')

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
                       value="{{ old('title', $project->title) }}"
                       required
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">Description *</label>
                <textarea name="description" rows="5" required
                          class="w-full bg-night border border-line rounded-lg p-3 text-ink">{{ old('description', $project->description) }}</textarea>
            </div>

            <div>
                <label class="block mb-2 text-ink">Technologies</label>
                <input type="text" name="technologies"
                       value="{{ old('technologies', $project->technologies) }}"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">Project Image</label>

                @if ($project->image)
                    <img src="{{ asset('storage/' . $project->image) }}"
                         alt="Current project image"
                         class="w-40 h-28 object-cover rounded-lg mb-3">
                @endif

                <input type="file" name="image" accept="image/*"
                       class="file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-signal file:px-4 file:py-2 file:font-semibold file:text-night w-full bg-night border border-line rounded-lg p-3 text-ink">
                <p class="text-sm text-mist mt-2">
                    Leave empty to keep the current image.
                </p>
            </div>

            <div>
                <label class="block mb-2 text-ink">GitHub URL</label>
                <input type="url" name="github_url"
                       value="{{ old('github_url', $project->github_url) }}"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">Live Demo URL</label>
                <input type="url" name="demo_url"
                       value="{{ old('demo_url', $project->demo_url) }}"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">Project Status</label>
                <select name="status"
                        class="w-full bg-night border border-line rounded-lg p-3 text-ink">
                    <option value="in_progress" @selected(old('status', $project->status) === 'in_progress')>
                        In Progress
                    </option>
                    <option value="completed" @selected(old('status', $project->status) === 'completed')>
                        Completed
                    </option>
                </select>
            </div>

            <div>
                <label class="flex items-center gap-3 text-ink">
                    <input type="checkbox" name="is_featured" value="1"
                           @checked(old('is_featured', $project->is_featured))
                           class="rounded bg-device border-line">
                    Feature this project on my portfolio
                </label>
            </div>

            <button type="submit"
                    class="bg-signal text-night hover:bg-ink px-6 py-3 rounded-lg font-semibold">
                Update Project
            </button>

        </form>
    </div>
@endsection
