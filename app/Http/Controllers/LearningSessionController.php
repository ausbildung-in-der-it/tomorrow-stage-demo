<?php

namespace App\Http\Controllers;

use App\Models\LearningSession;
use Inertia\Inertia;
use Inertia\Response;

class LearningSessionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Home', [
            'sessions' => LearningSession::query()
                ->where('status', 'completed')
                ->latest()
                ->get(['id', 'topic', 'author', 'icon', 'status', 'created_at']),
        ]);
    }

    public function show(LearningSession $session): Response
    {
        return Inertia::render('Session/Show', [
            'session' => $session,
        ]);
    }
}
