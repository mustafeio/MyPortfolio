@extends('layouts.admin')

@section('title', 'Website Settings')

@section('content')
<div class="max-w-5xl">


    <div class="mb-8">
        <h1 class="font-display text-3xl font-bold">Website Settings</h1>
        <p class="text-mist mt-2">Manage your website information and contact details.</p>
    </div>

    @if(session('success'))
        <div class="bg-ok/10 border border-ok/30 text-ok px-5 py-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-bad/10 border border-bad/40 text-bad px-5 py-4 rounded-lg mb-6">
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
        <div class="bg-panel border border-line/50 rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-6">General Information</h2>

            <div class="space-y-5">
                <div>
                    <label class="block text-sm text-ink mb-2">Website Title</label>
                    <input type="text" name="site_title"
                           value="{{ old('site_title', $settings['site_title'] ?? '') }}"
                           class="w-full bg-night border border-line rounded-lg px-4 py-3 text-ink focus:border-signal focus:ring-signal">
                </div>

                <div>
                    <label class="block text-sm text-ink mb-2">Website Description</label>
                    <textarea name="site_description" rows="4"
                              class="w-full bg-night border border-line rounded-lg px-4 py-3 text-ink focus:border-signal focus:ring-signal">{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Contact Settings -->
        <div class="bg-panel border border-line/50 rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-6">Contact Information</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm text-ink mb-2">Contact Email</label>
                    <input type="email" name="contact_email"
                           value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                           class="w-full bg-night border border-line rounded-lg px-4 py-3 text-ink focus:border-signal focus:ring-signal">
                </div>

                <div>
                    <label class="block text-sm text-ink mb-2">Contact Phone</label>
                    <input type="text" name="contact_phone"
                           value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                           class="w-full bg-night border border-line rounded-lg px-4 py-3 text-ink focus:border-signal focus:ring-signal">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm text-ink mb-2">Location</label>
                    <input type="text" name="location"
                           value="{{ old('location', $settings['location'] ?? '') }}"
                           class="w-full bg-night border border-line rounded-lg px-4 py-3 text-ink focus:border-signal focus:ring-signal">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="bg-signal text-night hover:bg-ink px-8 py-3 rounded-lg font-semibold transition">
                Save Settings
            </button>
        </div>

    </form>
</div>
@endsection
