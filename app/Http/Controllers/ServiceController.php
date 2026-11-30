<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Project;
use App\Models\Faq;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('order')->get();
        $faqs = Faq::orderBy('order')->get();

        return view('services.index', compact('services', 'faqs'));
    }

    public function show($slug)
    {
        // Handle potential slug aliases
        if ($slug === 'cleaning-service') {
            return redirect()->route('services.show', 'home-cleaning');
        }
        if ($slug === 'jasa-tukang' || $slug === 'jasa-tukang-perbaikan-dan-renovasi') {
            return redirect()->route('services.show', 'perbaikan-rumah');
        }
        if ($slug === 'ipal') {
            return redirect()->route('services.index');
        }

        $service = Service::where('slug', $slug)->firstOrFail();
        $solutions = $service->solutions()->orderBy('order')->get();
        $projects = Project::where('service_id', $service->id)->get();
        
        $videoProjects = Project::where('service_id', $service->id)->where('is_video', true)->get();
        if ($videoProjects->isEmpty()) {
            $videoProjects = Project::where('is_video', true)->take(2)->get();
        }

        $faqs = Faq::orderBy('order')->get();

        $dbTestimonials = Testimonial::where('is_published', true)
            ->where(function ($q) use ($service) {
                $q->where('service_id', $service->id)->orWhereNull('service_id');
            })
            ->latest()
            ->take(4)
            ->get();

        return view('services.show', compact('service', 'solutions', 'projects', 'videoProjects', 'faqs', 'dbTestimonials'));
    }

    public function storeReview(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'client_name' => 'required|string|max:80',
            'client_title' => 'nullable|string|max:100',
            'location' => 'required|string|max:60',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|min:10|max:600',
        ]);

        Testimonial::create([
            'service_id' => $validated['service_id'],
            'client_name' => $validated['client_name'],
            'client_title' => $validated['client_title'] ?: 'Pelanggan KOOTA SERVICE',
            'location' => $validated['location'],
            'rating' => $validated['rating'],
            'content' => $validated['content'],
            'order' => 0,
            'is_published' => true,
        ]);

        return redirect(url()->previous() . '#ulasan')
            ->with('review_success', __('Terima kasih! Ulasan Anda berhasil dikirim dan ditampilkan.'));
    }
}

