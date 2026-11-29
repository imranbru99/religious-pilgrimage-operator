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

        return back()->with('success', 'Thanks! Votivewake will follow up within one business day.');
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
            'shrine-brief' => [
                'title' => 'Shrine Brief',
                'summary' => 'Sites, dates, and pilgrim count.',
                'body' => 'Votivewake stores chaplain windows and the first sanctuary hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80',
            ],
            'chaplain-match-desk' => [
                'title' => 'Chaplain Match Desk',
                'summary' => 'Chaplains sequenced for the group.',
                'body' => 'Match jobs publish call times and shrine notes.',
                'image' => 'https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=1600&q=80',
            ],
            'sanctuary-stack' => [
                'title' => 'Sanctuary Stack',
                'summary' => 'Sanctuaries sequenced by day.',
                'body' => 'Sanctuary jobs store hours notes and backup chapels.',
                'image' => 'https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1600&q=80',
            ],
            'kit-routing' => [
                'title' => 'Kit Routing',
                'summary' => 'Prayer kits and handoffs.',
                'body' => 'Kit jobs publish pickup windows and inventory credits.',
                'image' => 'https://images.unsplash.com/photo-1484101403633-562f8917211b?auto=format&fit=crop&w=1600&q=80',
            ],
            'lodging-logistics' => [
                'title' => 'Lodging Logistics',
                'summary' => 'Rooms near shrine edges.',
                'body' => 'Lodging jobs attach maps and shuttle holds.',
                'image' => 'https://images.unsplash.com/photo-1502904550040-753459742ad4?auto=format&fit=crop&w=1600&q=80',
            ],
            'journey-week-support' => [
                'title' => 'Journey-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next chaplain callback.',
                'image' => 'https://images.unsplash.com/photo-1482514194978-15c8c9594585?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
