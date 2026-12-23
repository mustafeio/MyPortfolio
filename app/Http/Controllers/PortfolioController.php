<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Message;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PortfolioController extends Controller
{
    private function sharedData(): array
    {
        $profile = Profile::first();
        $settings = Setting::pluck('value', 'key');

        return [
            'profile' => $profile,
            'settings' => $settings,
            'socialLinks' => $this->socialLinks($settings),
            'contactEmail' => $profile?->email ?: $settings->get('contact_email'),
            'contactLocation' => $profile?->location ?: $settings->get('location'),
        ];
    }

    // The links saved on the admin dashboard, plus any rows in social_links.
    private function socialLinks(Collection $settings): Collection
    {
        $fromSettings = collect(config('social'))
            ->map(fn ($social, $key) => [
                'platform' => $key,
                'label' => $social['label'],
                'url' => $settings->get("{$key}_url"),
            ])
            ->filter(fn ($link) => filled($link['url']))
            ->values();

        $fromTable = SocialLink::where('is_visible', true)
            ->orderBy('display_order')
            ->get()
            ->map(fn ($link) => [
                'platform' => strtolower($link->platform),
                'label' => $link->platform,
                'url' => $link->url,
            ]);

        return $fromSettings->concat($fromTable)->unique('url')->values();
    }

    // The main certificate is a "Professional Certificate" if there is one,
    // otherwise the newest. The others follow, newest first.
    private function certificateList(): array
    {
        $all = Certificate::orderByDesc('issue_date')->latest()->get();
        $main = $all->first(fn ($c) => str_contains(strtolower($c->title), 'professional')) ?? $all->first();

        return [$main, $all->reject(fn ($c) => $c->is($main))->values()];
    }

    public function index()
    {
        $data = $this->sharedData();

        // The project marked as featured; if none is, the newest one.
        $data['project'] = Project::orderByDesc('is_featured')->latest()->first();

        // The timeline on Home runs from oldest to newest.
        [$data['mainCertificate'], $others] = $this->certificateList();
        $data['timeline'] = $others->take(8)->reverse()->values();

        return view('portfolio.index', $data);
    }

    public function about()
    {
        return view('portfolio.about', $this->sharedData());
    }

    public function skills()
    {
        $data = $this->sharedData();
        $data['skillGroups'] = Skill::orderBy('display_order')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        return view('portfolio.skills', $data);
    }

    public function projects()
    {
        $data = $this->sharedData();
        $data['projects'] = Project::orderByDesc('is_featured')->latest()->get();

        return view('portfolio.projects', $data);
    }

    public function certificates()
    {
        $data = $this->sharedData();
        [$data['mainCertificate'], $data['certificates']] = $this->certificateList();

        return view('portfolio.certificates', $data);
    }

    public function education()
    {
        $data = $this->sharedData();
        $data['educations'] = Education::orderByDesc('start_date')->get();

        return view('portfolio.education', $data);
    }

    public function contact()
    {
        return view('portfolio.contact', $this->sharedData());
    }

    // Save a visitor's message. It appears in Admin > Messages.
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10|max:5000',
        ]);

        // "website" is hidden from people, so only spam bots fill it in.
        if (blank($request->input('website'))) {
            Message::create($validated);
        }

        return redirect()
            ->route('portfolio.contact')
            ->with('success', 'Thank you! Your message has been sent.');
    }
}
