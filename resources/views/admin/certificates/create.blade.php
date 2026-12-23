@extends('layouts.admin')

@section('title', 'Add Certificate')

@section('content')
<div class="max-w-4xl">

        <a href="{{ route('admin.certificates.index') }}"
           class="text-signal hover:text-ink">
            Back to Certificates
        </a>

        <h1 class="font-display text-3xl font-bold mt-6 mb-2">
            Add New Certificate
        </h1>

        <p class="text-mist mb-8">
            Enter your certificate information.
        </p>

        <form method="POST"
              action="{{ route('admin.certificates.store') }}"
              enctype="multipart/form-data"
              class="bg-panel border border-line/50 rounded-xl p-8 space-y-6">

            @csrf

            @if ($errors->any())
                <div class="bg-bad/10 border border-bad/40 text-bad p-4 rounded-lg">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                <label class="block mb-2 text-ink">
                    Certificate Title *
                </label>

                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       required
                       placeholder="Google Cybersecurity Professional Certificate"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Issuing Organization *
                </label>

                <input type="text"
                       name="issuer"
                       value="{{ old('issuer') }}"
                       required
                       placeholder="Google / Coursera / Cisco"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Issue Date
                </label>

                <input type="date"
                       name="issue_date"
                       value="{{ old('issue_date') }}"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Credential ID
                </label>

                <input type="text"
                       name="credential_id"
                       value="{{ old('credential_id') }}"
                       placeholder="Enter credential ID"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Certificate File
                </label>

                <input type="file"
                       name="certificate_file"
                       accept=".pdf,.jpg,.jpeg,.png,.webp"
                       class="file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-signal file:px-4 file:py-2 file:font-semibold file:text-night w-full bg-night border border-line rounded-lg p-3 text-ink">

                <p class="text-sm text-mist mt-2">
                    Accepted formats: PDF, JPG, PNG and WEBP. Maximum size: 5 MB.
                </p>
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Verification URL
                </label>

                <input type="url"
                       name="verification_url"
                       value="{{ old('verification_url') }}"
                       placeholder="https://www.coursera.org/account/accomplishments/verify/..."
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Description
                </label>

                <textarea name="description"
                          rows="5"
                          placeholder="Describe what you learned or achieved..."
                          class="w-full bg-night border border-line rounded-lg p-3 text-ink">{{ old('description') }}</textarea>
            </div>

            <div class="flex flex-wrap gap-4">

                <button type="submit"
                        class="bg-signal text-night hover:bg-ink px-6 py-3 rounded-lg font-semibold">
                    Save Certificate
                </button>

                <a href="{{ route('admin.certificates.index') }}"
                   class="border border-line hover:border-signal hover:text-signal px-6 py-3 rounded-lg">
                    Cancel
                </a>

            </div>

        </form>

    </div>
@endsection
