<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class ComponentCatalogController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Components');
    }

    public function show(string $category, string $page): Response
    {
        $categories = config('velzon');
        $entry = $categories[$category]['pages'][$page] ?? null;

        abort_unless(is_array($entry), 404);

        return Inertia::render($entry['component']);
    }
}
