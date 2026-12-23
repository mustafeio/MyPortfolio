@extends('layouts.admin')

@section('title', 'Manage Profile')

@section('content')
<div class="max-w-5xl">


        <!-- Page Heading -->
        <div class="mb-8">
            <h1 class="font-display text-3xl font-bold">Profile Management</h1>
            <p class="text-mist mt-2">
                Manage the personal information displayed on your public portfolio.
            </p>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-ok/10 border border-ok/30 text-ok p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="bg-bad/10 border border-bad/40 text-bad p-4 rounded-lg mb-6">
                <p class="font-semibold mb-2">Please fix these errors:</p>

                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Profile Form -->
        <form action="{{ route('admin.profile.update') }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-panel border border-line/50 rounded-2xl p-6 md:p-8 space-y-6">

            @csrf
            @method('PUT')

            <!-- Current Profile Image -->
            <div>
                <label class="block text-sm font-medium text-ink mb-3">
                    Current Profile Photo
                </label>

                @if($profile->profile_image)
                    <img src="{{ asset('storage/' . $profile->profile_image) }}"
                         alt="Profile Photo"
                         class="w-28 h-28 rounded-full object-cover border-4 border-line">
                @else
                    <div class="w-28 h-28 rounded-full bg-device flex items-center justify-center text-mist">
                        No Photo
                    </div>
                @endif
            </div>

            <!-- Full Name -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Full Name *
                </label>

                <input type="text"
                       name="full_name"
                       value="{{ old('full_name', $profile->full_name) }}"
                       required
                       class="w-full bg-night border border-line rounded-lg px-4 py-3 text-ink focus:border-signal focus:ring-signal">
            </div>

            <!-- Professional Title -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Professional Title
                </label>

                <input type="text"
                       name="professional_title"
                       value="{{ old('professional_title', $profile->professional_title) }}"
                       placeholder="Networking & Cybersecurity Student"
                       class="w-full bg-night border border-line rounded-lg px-4 py-3 text-ink focus:border-signal focus:ring-signal">
            </div>

            <!-- Biography -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    About Me / Biography
                </label>

                <textarea name="bio"
                          rows="6"
                          placeholder="Write a short introduction about yourself..."
                          class="w-full bg-night border border-line rounded-lg px-4 py-3 text-ink focus:border-signal focus:ring-signal">{{ old('bio', $profile->bio) }}</textarea>
            </div>

            <!-- Location -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Location
                </label>

                <input type="text"
                       name="location"
                       value="{{ old('location', $profile->location) }}"
                       placeholder="Laascaanood, Somalia"
                       class="w-full bg-night border border-line rounded-lg px-4 py-3 text-ink focus:border-signal focus:ring-signal">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Contact Email
                </label>

                <input type="email"
                       name="email"
                       value="{{ old('email', $profile->email) }}"
                       placeholder="your@email.com"
                       class="w-full bg-night border border-line rounded-lg px-4 py-3 text-ink focus:border-signal focus:ring-signal">
            </div>

            <!-- Upload Profile Image -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Upload New Profile Photo
                </label>

                <input type="file"
                       name="profile_image"
                       accept="image/jpeg,image/png,image/webp"
                       class="file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-signal file:px-4 file:py-2 file:font-semibold file:text-night w-full bg-night border border-line rounded-lg px-4 py-3 text-ink">

                <p class="text-sm text-mist mt-2">
                    JPG, PNG or WEBP. Maximum size: 5 MB.
                </p>
            </div>

            <!-- Current CV -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Current CV
                </label>

                @if($profile->cv_file)
                    <a href="{{ asset('storage/' . $profile->cv_file) }}"
                       target="_blank"
                       class="text-signal hover:text-ink underline">
                        View Current CV
                    </a>
                @else
                    <p class="text-mist text-sm">No CV uploaded yet.</p>
                @endif
            </div>

            <!-- Upload CV -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Upload New CV (PDF)
                </label>

                <input type="file"
                       name="cv_file"
                       accept=".pdf,application/pdf"
                       class="file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-signal file:px-4 file:py-2 file:font-semibold file:text-night w-full bg-night border border-line rounded-lg px-4 py-3 text-ink">

                <p class="text-sm text-mist mt-2">
                    PDF only. Maximum size: 5 MB.
                </p>
            </div>

            <!-- Submit -->
            <div class="pt-4 border-t border-line/50">
                <button type="submit"
                        class="bg-signal text-night hover:bg-ink px-8 py-3 rounded-lg font-semibold transition">
                    Save Profile Changes
                </button>
            </div>

        </form>

    </div>
@endsection
