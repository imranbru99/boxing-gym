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

        return back()->with('success', 'Thanks! Hooklane will follow up within one business day.');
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
            'bagwork-class' => [
                'title' => 'Bagwork Class',
                'summary' => 'Heavy bag intervals with coach cues and conditioning finishers.',
                'body' => 'Hooklane stages glove loaners against class capacity.',
                'image' => 'https://images.unsplash.com/photo-1549719386-91ced36ddc6e?auto=format&fit=crop&w=1600&q=80',
            ],
            'pad-session' => [
                'title' => 'Pad Session',
                'summary' => 'Partner pad rounds with timed combinations.',
                'body' => 'Pad jobs book coach pairs so ratios stay safe.',
                'image' => 'https://images.unsplash.com/photo-1552072092-7f9b1d441c9b?auto=format&fit=crop&w=1600&q=80',
            ],
            'beginner-pathway' => [
                'title' => 'Beginner Pathway',
                'summary' => 'Four-week intro covering stance, defense, and bag etiquette.',
                'body' => 'Pathways store progression notes before sparring eligibility.',
                'image' => 'https://images.unsplash.com/photo-1517438328217-8e998e5e6f2b?auto=format&fit=crop&w=1600&q=80',
            ],
            'sparring-clinic' => [
                'title' => 'Sparring Clinic',
                'summary' => 'Supervised rounds for cleared members only.',
                'body' => 'Clinics require pathway completion notes on the member file.',
                'image' => 'https://images.unsplash.com/photo-1517438476312-10d79c077509?auto=format&fit=crop&w=1600&q=80',
            ],
            'gym-membership' => [
                'title' => 'Gym Membership',
                'summary' => 'Monthly access with class credits and open bag hours.',
                'body' => 'Dues and freeze windows live on the membership job.',
                'image' => 'https://images.unsplash.com/photo-1599058945522-28d584b6f14f?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-coaching' => [
                'title' => 'Private Coaching',
                'summary' => '1:1 technique and fight-camp style sessions.',
                'body' => 'Private hours track against coach availability.',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
