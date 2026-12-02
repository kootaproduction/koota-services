<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Models\Faq;
use App\Models\Transformation;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category', 'All');
        $transformations = Transformation::with('service')->orderBy('order')->get();
        $services = Service::orderBy('order')->get();
        $faqs = Faq::orderBy('order')->get();

        return view('portfolio.index', compact('transformations', 'services', 'category', 'faqs'));
    }


    public function show($idOrSlug)
    {
        $project = Project::where('id', $idOrSlug)
            ->orWhere('slug', $idOrSlug)
            ->with('service')
            ->firstOrFail();

        $relatedProjects = Project::where('id', '!=', $project->id)
            ->where(function ($q) use ($project) {
                $q->where('category_name', $project->category_name)
                  ->orWhere('service_id', $project->service_id);
            })
            ->take(3)
            ->get();

        if ($relatedProjects->isEmpty()) {
            $relatedProjects = Project::where('id', '!=', $project->id)->take(3)->get();
        }

        $faqs = Faq::orderBy('order')->get();

        return view('portfolio.show', compact('project', 'relatedProjects', 'faqs'));
    }
}
