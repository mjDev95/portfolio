<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Content;
use App\Models\ContentType;
use App\Models\Tag;
use App\Models\User;
use App\Services\PortfolioCacheService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ContentController extends Controller
{
    protected function getTenant(): ?User
    {
        return app()->bound('currentTenant') ? app('currentTenant') : User::getPrimaryClient();
    }

    protected function isCustomTenant(): bool
    {
        return app()->bound('isCustomTenant') ? (bool) app('isCustomTenant') : false;
    }

    public function index(string $typeSlug): View|JsonResponse|RedirectResponse
    {
        $tenant = $this->getTenant();
        $isCustom = $this->isCustomTenant();
        $tenantUserIds = $tenant ? $tenant->getTenantUserIds() : [];

        $cptQuery = ContentType::where('is_public', true)
            ->where(function ($q) use ($typeSlug) {
                $q->where('public_slug', $typeSlug)
                    ->orWhere('slug', $typeSlug);
            });

        if ($isCustom && ! empty($tenantUserIds)) {
            $cptQuery->where(function ($q) use ($tenantUserIds) {
                $q->whereIn('user_id', $tenantUserIds)
                    ->orWhereNull('user_id')
                    ->orWhereHas('users', fn ($u) => $u->whereIn('users.id', $tenantUserIds));
            });
        }

        $cpt = $cptQuery->firstOrFail();

        $selectedCategory = request('categoria') ?: request('category');

        // Si se recibe por query param, redirigir 301 a la ruta canónica dedicada de categoría estilo WordPress
        if ($selectedCategory && ! request()->ajax() && request()->header('X-Requested-With') !== 'XMLHttpRequest') {
            return redirect()->route('public.content.category', [
                'typeSlug' => $cpt->public_route_slug,
                'categorySlug' => $selectedCategory,
            ], 301);
        }

        $query = Content::where('content_type_id', $cpt->id);

        if ($isCustom && ! empty($tenantUserIds)) {
            $query->whereIn('user_id', $tenantUserIds);
        }

        $query->with([
            'media' => fn ($q) => $q->where('content_media.collection', 'thumbnail'),
            'categories',
            'tags',
        ])->published();

        $query->orderBy('sort_order')->orderByDesc('published_at');

        // Paginación asíncrona diferida para el Blog (5 iniciales + 10 por scroll)
        if ($cpt->slug === 'blog') {
            $page = max((int) request('page', 1), 1);
            $offset = $page === 1 ? 0 : 5 + ($page - 2) * 10;
            $limit = $page === 1 ? 5 : 10;

            if (request()->ajax() || request()->header('X-Requested-With') === 'XMLHttpRequest' || request()->wantsJson()) {
                $total = (clone $query)->count();
                $items = (clone $query)->skip($offset)->take($limit)->get();
                $hasMore = ($offset + $items->count()) < $total;
                $nextPage = $hasMore ? $page + 1 : null;

                return response()->json([
                    'html' => view('public.content.blog.partials.card-item', [
                        'contents' => $items,
                        'cpt' => $cpt,
                    ])->render(),
                    'has_more' => $hasMore,
                    'next_page' => $nextPage,
                    'total' => $total,
                    'title' => 'Blog — '.config('app.name'),
                    'category_slug' => '',
                ]);
            }

            $total = (clone $query)->count();
            $contents = (clone $query)->take(5)->get();
            $hasMore = $total > 5;
            $nextPage = $hasMore ? 2 : null;
        } else {
            $contents = $query->paginate(9)->withQueryString();
            $hasMore = false;
            $nextPage = null;
            $total = $contents->total();
        }

        $categories = Category::whereHas('contents', function ($q) use ($cpt, $isCustom, $tenantUserIds) {
            $q->where('content_type_id', $cpt->id)
                ->when($isCustom && ! empty($tenantUserIds), fn ($sub) => $sub->whereIn('user_id', $tenantUserIds))
                ->published();
        })->withCount(['contents' => function ($q) use ($cpt, $isCustom, $tenantUserIds) {
            $q->where('content_type_id', $cpt->id)
                ->when($isCustom && ! empty($tenantUserIds), fn ($sub) => $sub->whereIn('user_id', $tenantUserIds))
                ->published();
        }])->get();

        $view = view()->exists("public.content.{$cpt->slug}.index")
            ? "public.content.{$cpt->slug}.index"
            : (view()->exists('public.content.universal-index')
                ? 'public.content.universal-index'
                : 'content.index');

        return view($view, [
            'cpt' => $cpt,
            'contentType' => $cpt,
            'contents' => $contents,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'hasMore' => $hasMore,
            'nextPage' => $nextPage,
            'total' => $total,
            'tenant' => $tenant,
        ]);
    }

    /**
     * Vista de archivo dedicada por Categoría (estilo taxonomías de WordPress)
     */
    public function category(string $typeSlug, string $categorySlug): View|JsonResponse
    {
        $tenant = $this->getTenant();
        $isCustom = $this->isCustomTenant();
        $tenantUserIds = $tenant ? $tenant->getTenantUserIds() : [];

        $cptQuery = ContentType::where('is_public', true)
            ->where(function ($q) use ($typeSlug) {
                $q->where('public_slug', $typeSlug)
                    ->orWhere('slug', $typeSlug);
            });

        if ($isCustom && ! empty($tenantUserIds)) {
            $cptQuery->where(function ($q) use ($tenantUserIds) {
                $q->whereIn('user_id', $tenantUserIds)
                    ->orWhereNull('user_id')
                    ->orWhereHas('users', fn ($u) => $u->whereIn('users.id', $tenantUserIds));
            });
        }

        $cpt = $cptQuery->firstOrFail();

        $category = Category::where('slug', $categorySlug)->firstOrFail();

        $query = Content::where('content_type_id', $cpt->id)
            ->when($isCustom && ! empty($tenantUserIds), fn ($q) => $q->whereIn('user_id', $tenantUserIds))
            ->whereHas('categories', function ($q) use ($category) {
                $q->where('categories.id', $category->id);
            })
            ->with([
                'media' => fn ($q) => $q->where('content_media.collection', 'thumbnail'),
                'categories',
                'tags',
            ])
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('published_at');

        // Paginación asíncrona diferida para la categoría del Blog (5 iniciales + 10 por scroll)
        if ($cpt->slug === 'blog') {
            $page = max((int) request('page', 1), 1);
            $offset = $page === 1 ? 0 : 5 + ($page - 2) * 10;
            $limit = $page === 1 ? 5 : 10;

            if (request()->ajax() || request()->header('X-Requested-With') === 'XMLHttpRequest' || request()->wantsJson()) {
                $total = (clone $query)->count();
                $items = (clone $query)->skip($offset)->take($limit)->get();
                $hasMore = ($offset + $items->count()) < $total;
                $nextPage = $hasMore ? $page + 1 : null;

                return response()->json([
                    'html' => view('public.content.blog.partials.card-item', [
                        'contents' => $items,
                        'cpt' => $cpt,
                    ])->render(),
                    'has_more' => $hasMore,
                    'next_page' => $nextPage,
                    'total' => $total,
                    'title' => $category->name.' — Blog — '.config('app.name'),
                    'category_slug' => $category->slug,
                ]);
            }

            $total = (clone $query)->count();
            $contents = (clone $query)->take(5)->get();
            $hasMore = $total > 5;
            $nextPage = $hasMore ? 2 : null;
        } else {
            $contents = $query->paginate(9)->withQueryString();
            $hasMore = false;
            $nextPage = null;
            $total = $contents->total();
        }

        $categories = Category::whereHas('contents', function ($q) use ($cpt, $isCustom, $tenantUserIds) {
            $q->where('content_type_id', $cpt->id)
                ->when($isCustom && ! empty($tenantUserIds), fn ($sub) => $sub->whereIn('user_id', $tenantUserIds))
                ->published();
        })->withCount(['contents' => function ($q) use ($cpt, $isCustom, $tenantUserIds) {
            $q->where('content_type_id', $cpt->id)
                ->when($isCustom && ! empty($tenantUserIds), fn ($sub) => $sub->whereIn('user_id', $tenantUserIds))
                ->published();
        }])->get();

        $view = view()->exists("public.content.{$cpt->slug}.category")
            ? "public.content.{$cpt->slug}.category"
            : (view()->exists("public.content.{$cpt->slug}.index")
                ? "public.content.{$cpt->slug}.index"
                : 'public.content.universal-index');

        return view($view, [
            'cpt' => $cpt,
            'contentType' => $cpt,
            'category' => $category,
            'contents' => $contents,
            'categories' => $categories,
            'selectedCategory' => $category->slug,
            'hasMore' => $hasMore,
            'nextPage' => $nextPage,
            'total' => $total,
            'tenant' => $tenant,
        ]);
    }

    /**
     * Vista de archivo dedicada por Etiqueta / Tag (estilo taxonomías de WordPress)
     */
    public function tag(string $typeSlug, string $tagSlug): View|JsonResponse
    {
        $tenant = $this->getTenant();
        $isCustom = $this->isCustomTenant();
        $tenantUserIds = $tenant ? $tenant->getTenantUserIds() : [];

        $cptQuery = ContentType::where('is_public', true)
            ->where(function ($q) use ($typeSlug) {
                $q->where('public_slug', $typeSlug)
                    ->orWhere('slug', $typeSlug);
            });

        if ($isCustom && ! empty($tenantUserIds)) {
            $cptQuery->where(function ($q) use ($tenantUserIds) {
                $q->whereIn('user_id', $tenantUserIds)
                    ->orWhereNull('user_id')
                    ->orWhereHas('users', fn ($u) => $u->whereIn('users.id', $tenantUserIds));
            });
        }

        $cpt = $cptQuery->firstOrFail();

        $tag = Tag::where('slug', $tagSlug)->firstOrFail();

        $query = Content::where('content_type_id', $cpt->id)
            ->when($isCustom && ! empty($tenantUserIds), fn ($q) => $q->whereIn('user_id', $tenantUserIds))
            ->whereHas('tags', function ($q) use ($tag) {
                $q->where('tags.id', $tag->id);
            })
            ->with([
                'media' => fn ($q) => $q->where('content_media.collection', 'thumbnail'),
                'categories',
                'tags',
            ])
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('published_at');

        // Paginación asíncrona diferida para la etiqueta del Blog (5 iniciales + 10 por scroll)
        if ($cpt->slug === 'blog') {
            $page = max((int) request('page', 1), 1);
            $offset = $page === 1 ? 0 : 5 + ($page - 2) * 10;
            $limit = $page === 1 ? 5 : 10;

            if (request()->ajax() || request()->header('X-Requested-With') === 'XMLHttpRequest' || request()->wantsJson()) {
                $total = (clone $query)->count();
                $items = (clone $query)->skip($offset)->take($limit)->get();
                $hasMore = ($offset + $items->count()) < $total;
                $nextPage = $hasMore ? $page + 1 : null;

                return response()->json([
                    'html' => view('public.content.blog.partials.card-item', [
                        'contents' => $items,
                        'cpt' => $cpt,
                    ])->render(),
                    'has_more' => $hasMore,
                    'next_page' => $nextPage,
                    'total' => $total,
                    'title' => '#'.$tag->name.' — Blog — '.config('app.name'),
                    'tag_slug' => $tag->slug,
                ]);
            }

            $total = (clone $query)->count();
            $contents = (clone $query)->take(5)->get();
            $hasMore = $total > 5;
            $nextPage = $hasMore ? 2 : null;
        } else {
            $contents = $query->paginate(9)->withQueryString();
            $hasMore = false;
            $nextPage = null;
            $total = $contents->total();
        }

        $tags = Tag::whereHas('contents', function ($q) use ($cpt, $isCustom, $tenantUserIds) {
            $q->where('content_type_id', $cpt->id)
                ->when($isCustom && ! empty($tenantUserIds), fn ($sub) => $sub->whereIn('user_id', $tenantUserIds))
                ->published();
        })->withCount(['contents' => function ($q) use ($cpt, $isCustom, $tenantUserIds) {
            $q->where('content_type_id', $cpt->id)
                ->when($isCustom && ! empty($tenantUserIds), fn ($sub) => $sub->whereIn('user_id', $tenantUserIds))
                ->published();
        }])->orderBy('name')->get();

        $totalAll = Content::where('content_type_id', $cpt->id)
            ->when($isCustom && ! empty($tenantUserIds), fn ($q) => $q->whereIn('user_id', $tenantUserIds))
            ->published()
            ->count();

        $view = view()->exists("public.content.{$cpt->slug}.tag")
            ? "public.content.{$cpt->slug}.tag"
            : (view()->exists("public.content.{$cpt->slug}.category")
                ? "public.content.{$cpt->slug}.category"
                : (view()->exists("public.content.{$cpt->slug}.index")
                    ? "public.content.{$cpt->slug}.index"
                    : 'public.content.universal-index'));

        return view($view, [
            'cpt' => $cpt,
            'contentType' => $cpt,
            'tag' => $tag,
            'contents' => $contents,
            'tags' => $tags,
            'totalAll' => $totalAll,
            'selectedTag' => $tag->slug,
            'hasMore' => $hasMore,
            'nextPage' => $nextPage,
            'total' => $total,
            'tenant' => $tenant,
        ]);
    }

    public function show(string $typeSlug, string $slug): View
    {
        $tenant = $this->getTenant();
        $isCustom = $this->isCustomTenant();
        $tenantUserIds = $tenant ? $tenant->getTenantUserIds() : [];

        $cptQuery = ContentType::with('customFields')->where('is_public', true)
            ->where(function ($q) use ($typeSlug) {
                $q->where('public_slug', $typeSlug)
                    ->orWhere('slug', $typeSlug);
            });

        if ($isCustom && ! empty($tenantUserIds)) {
            $cptQuery->where(function ($q) use ($tenantUserIds) {
                $q->whereIn('user_id', $tenantUserIds)
                    ->orWhereNull('user_id')
                    ->orWhereHas('users', fn ($u) => $u->whereIn('users.id', $tenantUserIds));
            });
        }

        $cpt = $cptQuery->firstOrFail();

        $contentId = PortfolioCacheService::rememberPublicContentId($cpt->slug, $slug, function () use ($cpt, $slug, $isCustom, $tenantUserIds) {
            return Content::where('content_type_id', $cpt->id)
                ->where('slug', $slug)
                ->when($isCustom && ! empty($tenantUserIds), fn ($q) => $q->whereIn('user_id', $tenantUserIds))
                ->published()
                ->value('id');
        }, $isCustom ? $tenant?->id : null);

        abort_unless($contentId, 404);

        $content = Content::where('id', $contentId)
            ->when($isCustom && ! empty($tenantUserIds), fn ($q) => $q->whereIn('user_id', $tenantUserIds))
            ->with(['media', 'categories', 'tags', 'user'])
            ->firstOrFail();

        // Interlinking SEO: Siguiente proyecto (por sort_order / fecha de publicación)
        $nextPost = Content::where('content_type_id', $cpt->id)
            ->when($isCustom && ! empty($tenantUserIds), fn ($q) => $q->whereIn('user_id', $tenantUserIds))
            ->published()
            ->where('id', '!=', $content->id)
            ->where(function ($q) use ($content) {
                $q->where('sort_order', '>', $content->sort_order)
                    ->orWhere(function ($sub) use ($content) {
                        $sub->where('sort_order', $content->sort_order)
                            ->where('published_at', '<', $content->published_at ?? now());
                    });
            })
            ->with([
                'media' => fn ($q) => $q->where('content_media.collection', 'thumbnail'),
                'categories',
            ])
            ->orderBy('sort_order', 'asc')
            ->orderByDesc('published_at')
            ->first();

        // Si es el último, cicla al primer proyecto disponible para garantizar siempre interlinking SEO continuo
        if (! $nextPost) {
            $nextPost = Content::where('content_type_id', $cpt->id)
                ->when($isCustom && ! empty($tenantUserIds), fn ($q) => $q->whereIn('user_id', $tenantUserIds))
                ->published()
                ->where('id', '!=', $content->id)
                ->with([
                    'media' => fn ($q) => $q->where('content_media.collection', 'thumbnail'),
                    'categories',
                ])
                ->orderBy('sort_order', 'asc')
                ->orderByDesc('published_at')
                ->first();
        }

        $otherPosts = Content::where('content_type_id', $cpt->id)
            ->when($isCustom && ! empty($tenantUserIds), fn ($q) => $q->whereIn('user_id', $tenantUserIds))
            ->published()
            ->where('id', '!=', $content->id)
            ->with([
                'media' => fn ($q) => $q->where('content_media.collection', 'thumbnail'),
                'categories',
                'tags',
            ])
            ->orderByDesc('published_at')
            ->take(2)
            ->get();

        $view = view()->exists("public.content.{$cpt->slug}.show")
            ? "public.content.{$cpt->slug}.show"
            : (view()->exists('public.content.universal-show')
                ? 'public.content.universal-show'
                : 'content.show');

        return view($view, [
            'cpt' => $cpt,
            'contentType' => $cpt,
            'content' => $content,
            'otherPosts' => $otherPosts,
            'nextPost' => $nextPost,
            'nextProject' => $nextPost,
            'tenant' => $tenant,
        ]);
    }
}
