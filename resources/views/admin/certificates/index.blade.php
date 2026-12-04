
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Certificates | Mustafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-white min-h-screen">

<div class="max-w-7xl mx-auto px-6 py-8">

    <div class="mb-8">
        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-2 bg-slate-800 hover:bg-blue-600 text-white px-5 py-2 rounded-lg transition duration-200 font-medium">
            <span>&larr;</span> Back to Dashboard
        </a>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <p class="text-blue-400 text-sm uppercase tracking-wider font-semibold">Admin Panel</p>
            <h1 class="text-3xl font-bold mt-2">Manage Certificates</h1>
            <p class="text-slate-400 mt-2">Manage your professional certificates and achievements.</p>
        </div>

        <a href="{{ route('admin.certificates.create') }}"
           class="bg-blue-600 hover:bg-blue-700 px-5 py-3 rounded-lg font-semibold transition text-center">
            + Add Certificate
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-5 py-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-5 py-4 rounded-lg mb-6">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-800">
            <h2 class="text-lg font-semibold">All Certificates</h2>
            <p class="text-sm text-slate-400 mt-1">Total: {{ $certificates->count() }}</p>
        </div>

        @if($certificates->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-800/70 text-slate-400 text-sm">
                        <tr>
                            <th class="px-6 py-4">Certificate</th>
                            <th class="px-6 py-4">Issuer</th>
                            <th class="px-6 py-4">Issue Date</th>
                            <th class="px-6 py-4">Credential ID</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                        @foreach($certificates as $certificate)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4">
                                    <p class="font-semibold">{{ $certificate->title }}</p>
                                    @if($certificate->certificate_file)
                                        <a href="{{ asset('storage/' . $certificate->certificate_file) }}"
                                           target="_blank"
                                           class="text-blue-400 text-xs hover:underline">
                                            View Certificate
                                        </a>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-slate-300">
                                    {{ $certificate->issuer }}
                                </td>

                                <td class="px-6 py-4 text-slate-400 text-sm">
                                    {{ $certificate->issue_date ? $certificate->issue_date->format('M d, Y') : '—' }}
                                </td>

                                <td class="px-6 py-4 text-slate-400 text-sm">
                                    {{ $certificate->credential_id ?: '—' }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.certificates.edit', $certificate) }}"
                                           class="text-blue-400 hover:text-blue-300 text-sm font-medium">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.certificates.destroy', $certificate) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this certificate?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-red-400 hover:text-red-300 text-sm font-medium">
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
                <div class="text-4xl mb-4">🏆</div>
                <h3 class="text-xl font-semibold">No Certificates Yet</h3>
                <p class="text-slate-400 mt-2">Add your first certificate to your portfolio.</p>
                <a href="{{ route('admin.certificates.create') }}"
                   class="inline-block mt-5 bg-blue-600 hover:bg-blue-700 px-5 py-3 rounded-lg">
                    Add Certificate
                </a>
            </div>
        @endif
    </div>
</div>

</body>
</html>
