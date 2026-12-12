<?php

namespace App\Http\Controllers;

use App\Services\RecommendationService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected RecommendationService $recommendationService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $userProfile = $user->userProfile;
        $hasProfile = $userProfile && ($userProfile->body_shape || $userProfile->skin_tone || !empty($userProfile->preferred_styles));

        $curatedProducts = $this->recommendationService->getCuratedRecommendations($user, 8);
        $recentOrders = $user->orders()->with('items')->latest()->limit(3)->get();
        $cartCount = $user->cart?->items()?->sum('quantity') ?? 0;

        return view('dashboard', compact('user', 'userProfile', 'hasProfile', 'curatedProducts', 'recentOrders', 'cartCount'));
    }
}
