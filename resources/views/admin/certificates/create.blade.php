
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Certificate | Mustafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white min-h-screen">

    <div class="max-w-4xl mx-auto p-8">

        <a href="{{ route('admin.certificates.index') }}"
           class="text-blue-400 hover:text-blue-300">
            &larr; Back to Certificates
        </a>

        <h1 class="text-3xl font-bold mt-6 mb-2">
            Add New Certificate
        </h1>

        <p class="text-slate-400 mb-8">
            Enter your certificate information.
        </p>

        <form method="POST"
              action="{{ route('admin.certificates.store') }}"
              enctype="multipart/form-data"
              class="bg-slate-900 border border-slate-800 rounded-xl p-8 space-y-6">

            @csrf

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
                       value="{{ old('title') }}"
                       required
                       placeholder="Google Cybersecurity Professional Certificate"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Issuing Organization *
                </label>

                <input type="text"
                       name="issuer"
                       value="{{ old('issuer') }}"
                       required
                       placeholder="Google / Coursera / Cisco"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Issue Date
                </label>

                <input type="date"
                       name="issue_date"
                       value="{{ old('issue_date') }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Credential ID
                </label>

                <input type="text"
                       name="credential_id"
                       value="{{ old('credential_id') }}"
                       placeholder="Enter credential ID"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Certificate File
                </label>

                <input type="file"
                       name="certificate_file"
                       accept=".pdf,.jpg,.jpeg,.png,.webp"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">

                <p class="text-xs text-slate-500 mt-2">
                    Accepted formats: PDF, JPG, PNG and WEBP. Maximum size: 5 MB.
                </p>
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Verification URL
                </label>

                <input type="url"
                       name="verification_url"
                       value="{{ old('verification_url') }}"
                       placeholder="https://www.coursera.org/account/accomplishments/verify/..."
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">
            </div>

            <div>
                <label class="block mb-2 text-slate-300">
                    Description
                </label>

                <textarea name="description"
                          rows="5"
                          placeholder="Describe what you learned or achieved..."
                          class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white">{{ old('description') }}</textarea>
            </div>

            <div class="flex flex-wrap gap-4">

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold">
                    Save Certificate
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
