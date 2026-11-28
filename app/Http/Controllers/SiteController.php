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

        return back()->with('success', 'Thanks! Decodewise will follow up within one business day.');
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
            'literacy-assessment' => [
                'title' => 'Literacy Assessment',
                'summary' => 'Decoding, encoding, and fluency baseline with written recommendations.',
                'body' => 'Decodewise assessments produce clear next-step maps — not vague labels alone.',
                'image' => 'https://images.unsplash.com/photo-1456513087100-4dae35bfdb9d?auto=format&fit=crop&w=1600&q=80',
            ],
            'og-intervention' => [
                'title' => 'OG-Informed Intervention',
                'summary' => 'Cumulative structured literacy sessions with mastery checks.',
                'body' => 'Lessons are explicit and multisensory so new patterns stick before the next layer.',
                'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1600&q=80',
            ],
            'fluency-lab' => [
                'title' => 'Fluency Lab',
                'summary' => 'Timed, supported reading that builds automaticity without pressure theater.',
                'body' => 'Fluency work tracks accuracy and rate so confidence is earned, not faked.',
                'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1600&q=80',
            ],
            'spelling-patterns' => [
                'title' => 'Spelling Patterns',
                'summary' => 'Encoding practice tied to the same patterns taught in decoding.',
                'body' => 'Spelling is taught as a system — not weekly list memorization.',
                'image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1600&q=80',
            ],
            'family-coaching' => [
                'title' => 'Family Coaching',
                'summary' => 'Home drills that fit weeknights and reduce homework conflict.',
                'body' => 'Parents learn short, high-yield practice — not hour-long battles.',
                'image' => 'https://images.unsplash.com/photo-1471107340929-a87cd0f5b5f3?auto=format&fit=crop&w=1600&q=80',
            ],
            'school-report-packet' => [
                'title' => 'School Report Packet',
                'summary' => 'Summaries schools can use in meetings and accommodation planning.',
                'body' => 'Packets translate lab progress into language case teams understand.',
                'image' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
