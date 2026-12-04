
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Profile | Mustafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white min-h-screen">

    <div class="max-w-5xl mx-auto px-6 py-10">

        <!-- Back to Dashboard -->
        <div class="mb-8">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center gap-2 bg-slate-800 hover:bg-blue-600 text-white px-5 py-2 rounded-lg transition duration-200 font-medium">
                &larr; Back to Dashboard
            </a>
        </div>

        <!-- Page Heading -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold">Profile Management</h1>
            <p class="text-slate-400 mt-2">
                Manage the personal information displayed on your public portfolio.
            </p>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-6">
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
              class="bg-slate-900 border border-slate-800 rounded-2xl p-6 md:p-8 space-y-6">

            @csrf
            @method('PUT')

            <!-- Current Profile Image -->
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-3">
                    Current Profile Photo
                </label>

                @if($profile->profile_image)
                    <img src="{{ asset('storage/' . $profile->profile_image) }}"
                         alt="Profile Photo"
                         class="w-28 h-28 rounded-full object-cover border-4 border-slate-700">
                @else
                    <div class="w-28 h-28 rounded-full bg-slate-800 flex items-center justify-center text-slate-400">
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
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500">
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
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500">
            </div>

            <!-- Biography -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    About Me / Biography
                </label>

                <textarea name="bio"
                          rows="6"
                          placeholder="Write a short introduction about yourself..."
                          class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500">{{ old('bio', $profile->bio) }}</textarea>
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
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500">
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
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500">
            </div>

            <!-- Upload Profile Image -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Upload New Profile Photo
                </label>

                <input type="file"
                       name="profile_image"
                       accept="image/jpeg,image/png,image/webp"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-slate-300">

                <p class="text-xs text-slate-500 mt-2">
                    JPG, PNG or WEBP. Maximum size: 2 MB.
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
                       class="text-blue-400 hover:text-blue-300 underline">
                        View Current CV
                    </a>
                @else
                    <p class="text-slate-500 text-sm">No CV uploaded yet.</p>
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
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-slate-300">

                <p class="text-xs text-slate-500 mt-2">
                    PDF only. Maximum size: 5 MB.
                </p>
            </div>

            <!-- Submit -->
            <div class="pt-4 border-t border-slate-800">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 px-8 py-3 rounded-lg font-semibold transition">
                    Save Profile Changes
                </button>
            </div>

        </form>

    </div>

</body>
</html>
