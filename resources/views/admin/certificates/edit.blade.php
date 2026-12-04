
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Certificate | Mustafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white min-h-screen">

    <div class="max-w-4xl mx-auto p-8">

        <a href="{{ route('admin.certificates.index') }}"
           class="inline-flex items-center gap-2 bg-slate-800 hover:bg-blue-600 text-white px-5 py-2 rounded-lg transition duration-200 font-medium">
            &larr; Back to Certificates
        </a>

        <h1 class="text-3xl font-bold mt-6 mb-2">
            Edit Certificate
        </h1>

        <p class="text-slate-400 mb-8">
            Update your certificate information.
        </p>

        <form method="POST"
              action="{{ route('admin.certificates.update', $certificate) }}"
              enctype="multipart/form-data"
              class="bg-slate-900 border border-slate-800 rounded-xl p-8 space-y-6">

            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="bg-red-900/40 border border-red-700 text-red-300 p-4 rounded-lg">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                <label class="block mb-2 text-slate-300">
                    Certificate Title *
                </label>

                <input type="text"
                       name="title"
                       value="{{ old('title', $certificate->title) }}"
                       required
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Issuing Organization *
                </label>

                <input type="text"
                       name="issuer"
                       value="{{ old('issuer', $certificate->issuer) }}"
                       required
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Issue Date
                </label>

                <input type="date"
                       name="issue_date"
                       value="{{ old('issue_date', $certificate->issue_date) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Credential ID
                </label>

                <input type="text"
                       name="credential_id"
                       value="{{ old('credential_id', $certificate->credential_id) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Current Certificate File
                </label>

                @if ($certificate->certificate_file)

                    <a href="{{ asset('storage/' . $certificate->certificate_file) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-block text-blue-400 hover:text-blue-300 mb-3">
                        View Current Certificate
                    </a>

                @else

                    <p class="text-slate-500 mb-3">No file uploaded.</p>

                @endif

                <input type="file"
                       name="certificate_file"
                       accept=".pdf,.jpg,.jpeg,.png,.webp"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">

                <p class="text-xs text-slate-500 mt-2">
                    Leave empty to keep the current file. Maximum size: 5 MB.
                </p>
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Verification URL
                </label>

                <input type="url"
                       name="verification_url"
                       value="{{ old('verification_url', $certificate->verification_url) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Description
                </label>

                <textarea name="description"
                          rows="5"
                          class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">{{ old('description', $certificate->description) }}</textarea>
            </div>

            <div class="flex flex-wrap gap-4">

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold">
                    Update Certificate
                </button>

                <a href="{{ route('admin.certificates.index') }}"
                   class="bg-slate-700 hover:bg-slate-600 px-6 py-3 rounded-lg">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</body>
</html>
