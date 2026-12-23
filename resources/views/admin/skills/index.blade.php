@extends('layouts.admin')

@section('title', 'Manage Skills')

@section('content')
<div class="max-w-7xl">


    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="font-display text-3xl font-bold">Manage Skills</h1>
            <p class="text-mist mt-2">Manage your technical and professional skills.</p>
        </div>

        <a href="{{ route('admin.skills.create') }}"
           class="bg-signal text-night hover:bg-ink px-5 py-3 rounded-lg font-semibold transition text-center">
            + Add Skill
        </a>
    </div>

    @if(session('success'))
        <div class="bg-ok/10 border border-ok/30 text-ok px-5 py-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-panel border border-line/50 rounded-xl overflow-hidden">

        <div class="px-6 py-5 border-b border-line/50">
            <h2 class="text-lg font-semibold">All Skills</h2>
            <p class="text-sm text-mist mt-1">Total: {{ $skills->count() }}</p>
        </div>

        @if($skills->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-device text-mist text-sm">
                        <tr>
                            <th class="px-6 py-4">Skill</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Proficiency</th>
                            <th class="px-6 py-4">Display Order</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-line/40">
                        @foreach($skills as $skill)
                            <tr class="hover:bg-device/60 transition">
                                <td class="px-6 py-4">
                                    <p class="font-semibold">{{ $skill->name }}</p>
                                    <p class="text-xs text-mist mt-1">
                                        {{ Str::limit($skill->description, 50) }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-ink">
                                    {{ $skill->category }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs whitespace-nowrap bg-device text-signal">
                                        {{ $skill->proficiency }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-mist">
                                    {{ $skill->display_order }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.skills.edit', $skill) }}"
                                           class="text-signal hover:text-ink text-sm font-medium">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.skills.destroy', $skill) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this skill?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-bad hover:text-ink text-sm font-medium">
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
                <h3 class="text-xl font-semibold">No Skills Yet</h3>
                <p class="text-mist mt-2">Start by adding your skills.</p>
                <a href="{{ route('admin.skills.create') }}"
                   class="inline-block mt-5 bg-signal text-night hover:bg-ink px-5 py-3 rounded-lg">
                    Add Your First Skill
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
