<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'admin';

    /** @return array<string, mixed> */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => ['user' => $request->user()?->only('id', 'name', 'email')],
            'urls' => [
                'landing' => route('landing'),
                'login' => route('login'),
                'dashboard' => route('admin.dashboard'),
                'logout' => route('logout'),
                'components' => route('admin.components.index'),
            ],
            'adminModules' => function () use ($request): array {
                if (! $request->user()) {
                    return [];
                }

                $modules = [];

                foreach (config('admin_modules') as $slug => $module) {
                    $modules[] = [
                        ...$module,
                        'slug' => $slug,
                        'url' => route('admin.modules.show', ['module' => $slug]),
                    ];
                }

                return $modules;
            },
            'componentCatalog' => function () use ($request): array {
                if (! $request->user()) {
                    return [];
                }

                $catalog = [];

                foreach (config('velzon') as $category => $group) {
                    $pages = [];

                    foreach ($group['pages'] as $slug => $entry) {
                        $pages[] = [
                            ...$entry,
                            'url' => route('admin.components.show', ['category' => $category, 'page' => $slug]),
                        ];
                    }

                    $catalog[] = ['id' => $category, 'title' => $group['title'], 'pages' => $pages];
                }

                return $catalog;
            },
            'googleMapsKey' => fn () => $request->user() ? config('services.google_maps.key') : null,
        ];
    }
}
