<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class ModuleController extends Controller
{
    public function show(string $module): Response
    {
        $entry = config('admin_modules')[$module] ?? null;

        abort_unless(is_array($entry), 404);

        return Inertia::render('Admin/Module', [
            'module' => ['slug' => $module, 'title' => $entry['title']],
        ]);
    }
}
