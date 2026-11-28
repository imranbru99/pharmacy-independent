<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Rivermark will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'prescription-fill' => [
                'title' => 'Prescription Fill',
                'summary' => 'Retail fills with counseling notes and insurance adjudication logs.',
                'body' => 'Rivermark verifies therapy, documents counseling, and keeps pickup windows clear for caregivers.',
                'image' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1600&q=80',
            ],
            'medication-sync' => [
                'title' => 'Medication Sync',
                'summary' => 'Align chronic fills onto one pickup day with blister or pouch options.',
                'body' => 'Sync calendars reduce missed doses — ERP recalls flag when a therapy changes mid-cycle.',
                'image' => 'https://images.unsplash.com/photo-1576602976047-174e57a47881?auto=format&fit=crop&w=1600&q=80',
            ],
            'compounding' => [
                'title' => 'Compounding',
                'summary' => 'Custom capsules, suspensions, and topicals with lot tracking.',
                'body' => 'Compound jobs store formulas, beyond-use dates, and patient notes for the next refill.',
                'image' => 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?auto=format&fit=crop&w=1600&q=80',
            ],
            'immunizations' => [
                'title' => 'Immunizations',
                'summary' => 'Flu, COVID, shingles, and travel vaccines with standing-order workflows.',
                'body' => 'Vaccine inventory and appointment slots stay linked so clinics do not overbook empty vials.',
                'image' => 'https://images.unsplash.com/photo-1631549916768-4119b2e5f926?auto=format&fit=crop&w=1600&q=80',
            ],
            'mtm-consult' => [
                'title' => 'MTM Consult',
                'summary' => 'Medication therapy management for complex regimens.',
                'body' => 'Pharmacists review interactions, adherence barriers, and send summaries back to the care team.',
                'image' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1600&q=80',
            ],
            'dme-guidance' => [
                'title' => 'DME Guidance',
                'summary' => 'Blood pressure cuffs, nebulizers, and mobility aids with fit coaching.',
                'body' => 'Front-end DME is inventoried like Rx so managers know what is demo vs sale stock.',
                'image' => 'https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
