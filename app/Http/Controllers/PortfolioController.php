<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Certificate;
use App\Models\Skill;
use App\Models\Education;
use App\Models\SocialLink;

class PortfolioController extends Controller
{
    private function sharedData()
    {
        return [
            'profile' => Profile::first(),
            'socialLinks' => SocialLink::where('is_visible', true)
                ->orderBy('display_order')
                ->get(),
        ];
    }

    public function index()
    {
        return view('portfolio.index', $this->sharedData());
    }

    public function about()
    {
        return view('portfolio.about', $this->sharedData());
    }

    public function skills()
    {
        $data = $this->sharedData();
        $data['skills'] = Skill::orderBy('display_order')->get();

        return view('portfolio.skills', $data);
    }

    public function projects()
    {
        $data = $this->sharedData();
        $data['projects'] = Project::latest()->get();

        return view('portfolio.projects', $data);
    }

    public function certificates()
    {
        $data = $this->sharedData();
        $data['certificates'] = Certificate::latest()->get();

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
}
