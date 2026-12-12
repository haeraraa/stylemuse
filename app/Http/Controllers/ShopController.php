<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ShopController extends Controller
{
    public function __construct(
        protected RecommendationService $recommendationService
    ) {}

    public function index(Request $request)
    {
        $user = auth()->user();
        $userProfile = $user?->userProfile;
        $hasProfile = $userProfile && ($userProfile->body_shape || $userProfile->skin_tone || !empty($userProfile->preferred_styles));

        $query = Product::with(['category', 'variants', 'tags'])->where('status', 'active');

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category)->orWhere('id', $request->category));
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('category', fn($c) => $c->where('name', 'like', '%' . $searchTerm . '%'))
                  ->orWhereHas('tags', fn($t) => $t->where('attribute_value', 'like', '%' . $searchTerm . '%'));
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Determine sorting strategy
        $sort = $request->get('sort');
        if (!$sort && $hasProfile) {
            // Default to personalized match when user has profile
            $sort = 'match_desc';
        } elseif (!$sort) {
            $sort = 'newest';
        }

        // If sorting by standard DB columns and no recommendation filter
        if (in_array($sort, ['price_asc', 'price_desc', 'name_asc', 'newest']) && !$request->boolean('only_recommended')) {
            [$sortField, $sortDir] = match($sort) {
                'price_asc' => ['price', 'asc'],
                'price_desc' => ['price', 'desc'],
                'name_asc' => ['name', 'asc'],
                default => ['created_at', 'desc'],
            };

            $products = $query->orderBy($sortField, $sortDir)->paginate(12)->withQueryString();
            $this->recommendationService->enrichWithRecommendation($products->items(), $user);
        } else {
            // For match_desc or recommendation filtering: fetch all matching candidates, rank via Content-Based Filtering
            $allMatching = $query->get();
            $this->recommendationService->enrichWithRecommendation($allMatching, $user);

            // Optional filter: only show products with match_percentage >= 50%
            if ($request->boolean('only_recommended')) {
                $allMatching = $allMatching->filter(fn($p) => ($p->match_percentage ?? 0) >= 50);
            }

            // Sort by similarity score
            $sorted = $allMatching->sort(function ($a, $b) use ($sort) {
                if ($sort === 'match_desc') {
                    if (($b->match_score ?? 0) == ($a->match_score ?? 0)) {
                        return $b->created_at <=> $a->created_at;
                    }
                    return ($b->match_score ?? 0) <=> ($a->match_score ?? 0);
                }
                return 0;
            })->values();

            // Manual pagination for in-memory ranked items
            $perPage = 12;
            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $currentItems = $sorted->slice(($currentPage - 1) * $perPage, $perPage)->values();

            $products = new LengthAwarePaginator(
                $currentItems,
                $sorted->count(),
                $perPage,
                $currentPage,
                ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()]
            );
        }

        $categories = Category::withCount(['products' => fn($q) => $q->where('status', 'active')])->orderBy('name')->get();

        return view('shop.index', compact('products', 'categories', 'hasProfile', 'sort'));
    }

    public function show(Product $product)
    {
        if ($product->status !== 'active') {
            abort(404);
        }

        $product->load(['category', 'variants', 'tags']);
        $user = auth()->user();
        $matchAnalysis = $this->recommendationService->computeMatch($product, $user?->userProfile);

        $relatedProducts = Product::with(['category', 'variants', 'tags'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->limit(4)
            ->get();

        $this->recommendationService->enrichWithRecommendation($relatedProducts, $user);

        return view('shop.show', compact('product', 'relatedProducts', 'matchAnalysis'));
    }
}
