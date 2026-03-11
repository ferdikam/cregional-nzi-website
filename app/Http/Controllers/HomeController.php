<?php

namespace App\Http\Controllers;

use App\Enums\PublicationStatus;
use App\Enums\MarcheStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Commission;
use App\Models\Contact;
use App\Models\Document;
use App\Models\Evenement;
use App\Models\Marche;
use App\Models\Membre;
use App\Models\Page;
use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $articles = Article::published()
            ->with(['category', 'author', 'media'])
            ->recent()
            ->take(6)
            ->get();

        $projets = Projet::published()
            ->featured()
            ->with('media')
            ->take(4)
            ->get();

        $evenements = Evenement::published()
            ->upcoming()
            ->with('media')
            ->take(3)
            ->get();

        $stats = [
            'projets' => Projet::published()->count(),
            'membres' => Membre::active()->count(),
            'commissions' => Commission::active()->count(),
            'documents' => Document::published()->public()->count(),
        ];

        return view('pages.home', compact('articles', 'projets', 'evenements', 'stats'));
    }

    public function articles(Request $request): View
    {
        $query = Article::published()
            ->with(['category', 'author', 'media'])
            ->recent();

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                    ->orWhere('content', 'like', "%{$request->search}%");
            });
        }

        $articles = $query->paginate(12);
        $categories = Category::active()->withCount('articles')->ordered()->get();
        $featuredArticles = Article::published()->featured()->recent()->take(5)->get();

        return view('pages.articles.index', compact('articles', 'categories', 'featuredArticles'));
    }

    public function articleShow(Article $article): View
    {
        abort_if($article->status !== PublicationStatus::PUBLISHED, 404);

        $article->incrementViews();
        $article->load(['category', 'author', 'media']);

        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->when($article->category_id, fn($q) => $q->where('category_id', $article->category_id))
            ->recent()
            ->take(3)
            ->get();

        return view('pages.articles.show', compact('article', 'relatedArticles'));
    }

    public function projets(Request $request): View
    {
        $query = Projet::published()->with('media');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $projets = $query->orderByDesc('created_at')->paginate(12);

        return view('pages.projets.index', compact('projets'));
    }

    public function projetShow(Projet $projet): View
    {
        abort_if($projet->status !== PublicationStatus::PUBLISHED, 404);

        $projet->load('media');

        $relatedProjets = Projet::published()
            ->where('id', '!=', $projet->id)
            ->where('category', $projet->category)
            ->take(3)
            ->get();

        return view('pages.projets.show', compact('projet', 'relatedProjets'));
    }

    public function institution(): View
    {
        $bureau = Membre::active()->bureau()->ordered()->with('media')->get();
        $conseillers = Membre::active()->conseillers()->ordered()->with('media')->get();
        $commissions = Commission::active()->ordered()->with(['president', 'membres'])->get();

        return view('pages.institution', compact('bureau', 'conseillers', 'commissions'));
    }

    public function membreShow(Membre $membre): View
    {
        abort_if(!$membre->is_active, 404);

        $membre->load(['media', 'commissions']);

        return view('pages.membre', compact('membre'));
    }

    public function documents(Request $request): View
    {
        $query = Document::published()->public()->with('media');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('annee')) {
            $query->where('annee', $request->annee);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                    ->orWhere('reference', 'like', "%{$request->search}%");
            });
        }

        $documents = $query->recent()->paginate(20);
        $annees = Document::published()->distinct()->orderByDesc('annee')->pluck('annee');

        return view('pages.documents', compact('documents', 'annees'));
    }

    public function documentDownload(Document $document)
    {
        abort_if($document->status !== PublicationStatus::PUBLISHED, 404);
        abort_if(!$document->is_public, 403);

        $document->incrementDownloads();

        $media = $document->getFirstMedia('file');
        abort_if(!$media, 404);

        return response()->download($media->getPath(), $media->file_name);
    }

    public function marches(Request $request): View
    {
        $query = Marche::where('status', '!=', MarcheStatus::DRAFT)->with('media');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        if ($request->filled('status')) {
            if ($request->status === 'open') {
                $query->open();
            } elseif ($request->status === 'closed') {
                $query->closed();
            }
        }

        $marches = $query->recent()->paginate(10);
        $openCount = Marche::open()->count();

        return view('pages.marches.index', compact('marches', 'openCount'));
    }

    public function marcheShow(Marche $marche): View
    {
        abort_if($marche->status === MarcheStatus::DRAFT, 404);

        $marche->incrementViews();
        $marche->load('media');

        return view('pages.marches.show', compact('marche'));
    }

    public function marcheDownload(Marche $marche)
    {
        abort_if($marche->status === MarcheStatus::DRAFT, 404);

        $marche->incrementDownloads();

        $media = $marche->getFirstMedia('dossier');
        abort_if(!$media, 404);

        return response()->download($media->getPath(), $media->file_name);
    }

    public function evenements(Request $request): View
    {
        $query = Evenement::published()->public()->with('media');

        if ($request->filled('period')) {
            if ($request->period === 'upcoming') {
                $query->upcoming();
            } elseif ($request->period === 'past') {
                $query->past();
            }
        } else {
            $query->upcoming();
        }

        $evenements = $query->paginate(12);
        $featuredEvenements = Evenement::published()->featured()->upcoming()->take(3)->get();

        return view('pages.evenements', compact('evenements', 'featuredEvenements'));
    }

    public function evenementShow(Evenement $evenement): View
    {
        abort_if($evenement->status !== PublicationStatus::PUBLISHED, 404);

        $evenement->load('media');

        $relatedEvenements = Evenement::published()
            ->where('id', '!=', $evenement->id)
            ->upcoming()
            ->take(3)
            ->get();

        return view('pages.evenement', compact('evenement', 'relatedEvenements'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'telephone' => 'nullable|string|max:20',
            'sujet' => 'required|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        Contact::create([
            ...$validated,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.');
    }

    public function page(string $slug): View
    {
        $page = Page::where('slug', $slug)
            ->published()
            ->with('media')
            ->firstOrFail();

        return view('pages.page', compact('page'));
    }
}
