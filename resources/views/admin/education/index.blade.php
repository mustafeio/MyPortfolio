@extends('layouts.admin')

@section('title', 'Manage Education')

@section('content')
<div class="max-w-7xl">


    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="font-display text-3xl font-bold">Manage Education</h1>
            <p class="text-mist mt-2">Manage your academic background and qualifications.</p>
        </div>

        <a href="{{ route('admin.education.create') }}"
           class="bg-signal text-night hover:bg-ink px-5 py-3 rounded-lg font-semibold transition text-center">
            + Add Education
        </a>
    </div>

    @if(session('success'))
        <div class="bg-ok/10 border border-ok/30 text-ok px-5 py-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-panel border border-line/50 rounded-xl overflow-hidden">

        <div class="px-6 py-5 border-b border-line/50">
            <h2 class="text-lg font-semibold">Education History</h2>
            <p class="text-sm text-mist mt-1">Total records: {{ $educations->count() }}</p>
        </div>

        @if($educations->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-device text-mist text-sm">
                        <tr>
                            <th class="px-6 py-4">Institution</th>
                            <th class="px-6 py-4">Qualification</th>
                            <th class="px-6 py-4">Field of Study</th>
                            <th class="px-6 py-4">Period</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-line/40">
                        @foreach($educations as $item)
                            <tr class="hover:bg-device/60 transition">
                                <td class="px-6 py-4 font-semibold">
                                    {{ $item->institution }}
                                </td>

                                <td class="px-6 py-4 text-ink">
                                    {{ $item->qualification }}
                                </td>

                                <td class="px-6 py-4 text-ink">
                                    {{ $item->field_of_study ?: '—' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-mist">
                                    {{ $item->start_date ? $item->start_date->format('Y') : '—' }}
                                    -
                                    {{ $item->end_date ? $item->end_date->format('Y') : 'Present' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($item->status === 'completed')
                                        <span class="px-3 py-1 rounded-full text-xs whitespace-nowrap bg-ok/10 text-ok">
                                            Completed
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs whitespace-nowrap bg-warn/10 text-warn">
                                            Studying
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.education.edit', $item) }}"
                                           class="text-signal hover:text-ink text-sm font-medium">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.education.destroy', $item) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this education record?')">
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
                <h3 class="text-xl font-semibold">No Education Records Yet</h3>
                <p class="text-mist mt-2">Add your academic background.</p>
                <a href="{{ route('admin.education.create') }}"
                   class="inline-block mt-5 bg-signal text-night hover:bg-ink px-5 py-3 rounded-lg">
                    Add Education
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
