<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Welcome', [
            'projects' => Project::query()
                ->latest()
                ->get(['id', 'title', 'description', 'category', 'project_url']),
        ]);
    }
}
