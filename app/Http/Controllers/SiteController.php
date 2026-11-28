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

        return back()->with('success', 'Thanks! Scrubtrail will follow up within one business day — sooner for urgent fills.');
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
            'relief-shift-fill' => [
                'title' => 'Relief Shift Fill',
                'summary' => 'Same-week and next-week fills for sick calls and PTO gaps.',
                'body' => 'Scrubtrail matches shift length, department, and required skills so clinics are not training mid-rush.',
                'image' => 'https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?auto=format&fit=crop&w=1600&q=80',
            ],
            'temp-to-hire-placement' => [
                'title' => 'Temp-to-Hire Placement',
                'summary' => 'Trial placements with conversion terms for long-term hires.',
                'body' => 'Temp-to-hire includes skills notes and feedback checkpoints before conversion.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80',
            ],
            'weekend-surge-coverage' => [
                'title' => 'Weekend Surge Coverage',
                'summary' => 'Saturday and Sunday surge techs for high-volume hospitals.',
                'body' => 'Weekend coverage plans include on-call backups when census spikes.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
            'skills-assessment' => [
                'title' => 'Skills Assessment',
                'summary' => 'Checklist reviews for anesthesia, dentistry, lab, and ER tasks.',
                'body' => 'Assessments document what a tech can own on day one.',
                'image' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80',
            ],
            'credential-audit' => [
                'title' => 'Credential Audit',
                'summary' => 'License, CE, and vaccine record verification for your roster.',
                'body' => 'Audits keep expiring credentials from becoming morning surprises.',
                'image' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80',
            ],
            'workforce-planning' => [
                'title' => 'Workforce Planning',
                'summary' => 'Quarterly staffing models for multi-doctor schedules.',
                'body' => 'Planning sessions align tech hours with appointment templates.',
                'image' => 'https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
