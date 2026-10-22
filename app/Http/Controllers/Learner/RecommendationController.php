<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecommendationController extends Controller
{
    public function index(Request $request, RecommendationService $service): View
    {
        $recommendations = $request->user()->recommendations()->with('topic.quiz')->latest()->get();

        return view('learn.recommendations', [
            // Each pending recommendation comes with its checklist (review lessons + retake).
            'pending' => $recommendations->where('status', 'pending')
                ->map(fn ($r) => ['recommendation' => $r, 'progress' => $service->progressFor($r)]),
            'completed' => $recommendations->where('status', 'completed'),
        ]);
    }
}
