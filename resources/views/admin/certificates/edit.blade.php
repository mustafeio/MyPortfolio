@extends('layouts.admin')

@section('title', 'Edit Certificate')

@section('content')
<div class="max-w-4xl">

        <a href="{{ route('admin.certificates.index') }}"
           class="inline-flex items-center gap-2 bg-device hover:bg-line text-ink px-5 py-2 rounded-lg transition duration-200 font-medium">
            Back to Certificates
        </a>

        <h1 class="font-display text-3xl font-bold mt-6 mb-2">
            Edit Certificate
        </h1>

        <p class="text-mist mb-8">
            Update your certificate information.
        </p>

        <form method="POST"
              action="{{ route('admin.certificates.update', $certificate) }}"
              enctype="multipart/form-data"
              class="bg-panel border border-line/50 rounded-xl p-8 space-y-6">

            @csrf
            @method('PUT')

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
                       value="{{ old('title', $certificate->title) }}"
                       required
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Issuing Organization *
                </label>

                <input type="text"
                       name="issuer"
                       value="{{ old('issuer', $certificate->issuer) }}"
                       required
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Issue Date
                </label>

                <input type="date"
                       name="issue_date"
                       value="{{ old('issue_date', $certificate->issue_date?->format('Y-m-d')) }}"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Credential ID
                </label>

                <input type="text"
                       name="credential_id"
                       value="{{ old('credential_id', $certificate->credential_id) }}"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Current Certificate File
                </label>

                @if ($certificate->certificate_file)

                    <a href="{{ asset('storage/' . $certificate->certificate_file) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-block text-signal hover:text-ink mb-3">
                        View Current Certificate
                    </a>

                @else

                    <p class="text-mist mb-3">No file uploaded.</p>

                @endif

                <input type="file"
                       name="certificate_file"
                       accept=".pdf,.jpg,.jpeg,.png,.webp"
                       class="file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-signal file:px-4 file:py-2 file:font-semibold file:text-night w-full bg-night border border-line rounded-lg p-3 text-ink">

                <p class="text-sm text-mist mt-2">
                    Leave empty to keep the current file. Maximum size: 5 MB.
                </p>
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Verification URL
                </label>

                <input type="url"
                       name="verification_url"
                       value="{{ old('verification_url', $certificate->verification_url) }}"
                       class="w-full bg-night border border-line rounded-lg p-3 text-ink">
            </div>

            <div>
                <label class="block mb-2 text-ink">
                    Description
                </label>

                <textarea name="description"
                          rows="5"
                          class="w-full bg-night border border-line rounded-lg p-3 text-ink">{{ old('description', $certificate->description) }}</textarea>
            </div>

            <div class="flex flex-wrap gap-4">

                <button type="submit"
                        class="bg-signal text-night hover:bg-ink px-6 py-3 rounded-lg font-semibold">
                    Update Certificate
                </button>

                <a href="{{ route('admin.certificates.index') }}"
                   class="border border-line hover:border-signal hover:text-signal px-6 py-3 rounded-lg">
                    Cancel
                </a>

            </div>

        </form>

    </div>
@endsection
