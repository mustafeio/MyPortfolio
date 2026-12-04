
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Settings | Mustafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-white min-h-screen">

<div class="max-w-5xl mx-auto px-6 py-8">

    <div class="mb-8">
        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-2 bg-slate-800 hover:bg-blue-600 text-white px-5 py-2 rounded-lg transition duration-200 font-medium">
            <span>&larr;</span> Back to Dashboard
        </a>
    </div>

    <div class="mb-8">
        <p class="text-blue-400 text-sm uppercase tracking-wider font-semibold">Admin Panel</p>
        <h1 class="text-3xl font-bold mt-2">Website Settings</h1>
        <p class="text-slate-400 mt-2">Manage your website information and contact details.</p>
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

    <form action="{{ route('admin.settings.update') }}" method="POST"
          class="space-y-8">
        @csrf
        @method('PUT')

        <!-- General Settings -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-6">General Information</h2>

            <div class="space-y-5">
                <div>
                    <label class="block text-sm text-slate-300 mb-2">Website Title</label>
                    <input type="text" name="site_title"
                           value="{{ old('site_title', $settings['site_title'] ?? '') }}"
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Website Description</label>
                    <textarea name="site_description" rows="4"
                              class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none">{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Contact Settings -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-6">Contact Information</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm text-slate-300 mb-2">Contact Email</label>
                    <input type="email" name="contact_email"
                           value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Contact Phone</label>
                    <input type="text" name="contact_phone"
                           value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm text-slate-300 mb-2">Location</label>
                    <input type="text" name="location"
                           value="{{ old('location', $settings['location'] ?? '') }}"
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Social Links -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-6">Social Media Links</h2>

            <div class="space-y-5">
                <div>
                    <label class="block text-sm text-slate-300 mb-2">GitHub URL</label>
                    <input type="url" name="github_url"
                           value="{{ old('github_url', $settings['github_url'] ?? '') }}"
                           placeholder="https://github.com/username"
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">LinkedIn URL</label>
                    <input type="url" name="linkedin_url"
                           value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}"
                           placeholder="https://linkedin.com/in/username"
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Facebook URL</label>
                    <input type="url" name="facebook_url"
                           value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}"
                           placeholder="https://facebook.com/username"
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Twitter / X URL</label>
                    <input type="url" name="twitter_url"
                           value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}"
                           placeholder="https://x.com/username"
                           class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 px-8 py-3 rounded-lg font-semibold transition">
                Save Settings
            </button>
        </div>

    </form>
</div>

</body>
</html>
