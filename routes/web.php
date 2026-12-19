<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site (React SPA) + Filament admin
|--------------------------------------------------------------------------
| GET /              → React app (public/spa/index.html)
| GET /impressum …   → same (SPA fallback for client-side routes)
| GET /admin/*       → Filament (registered by Filament)
| API /api/v1/*      → routes/api.php (not handled here)
|--------------------------------------------------------------------------
*/

$serveSpaIndex = function () {
    $index = public_path('spa/index.html');

    if (! File::exists($index)) {
        return response(
            <<<'HTML'
<!DOCTYPE html>
<html lang="de"><head><meta charset="utf-8"><title>Frontend nicht gebaut</title></head>
<body style="font-family:system-ui;padding:2rem;max-width:40rem">
<h1>React-Frontend fehlt</h1>
<p>Bitte einmal bauen und nach <code>public/spa/</code> kopieren:</p>
<pre style="background:#f4f4f5;padding:1rem;border-radius:8px">cd Proguide2-main
npm install
npm run build:laravel</pre>
<p><a href="/admin">Zum Admin-Dashboard</a></p>
</body></html>
HTML
            ,
            503
        )->header('Content-Type', 'text/html; charset=UTF-8');
    }

    return response()->file($index, [
        'Content-Type' => 'text/html; charset=UTF-8',
    ]);
};

Route::get('/', $serveSpaIndex);

/*
| Fallback: direct load / refresh on React Router paths (e.g. /impressum).
| Must not capture admin, API, Livewire, storage, or static public assets.
*/
Route::fallback(function () use ($serveSpaIndex) {
    $path = trim(request()->path(), '/');

    $blocked = [
        'admin',
        'livewire',
        'api',
        'storage',
        'up',
        'css',
        'js',
        'filament',
        'build',
        'vendor',
    ];

    foreach ($blocked as $prefix) {
        if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
            abort(404);
        }
    }

    // Real files under /spa/assets/* are served by the web server when they exist.
    // If Laravel still handles /spa/… here, the asset is missing — return 404, not index.html.
    if ($path === 'spa' || str_starts_with($path, 'spa/')) {
        abort(404);
    }

    return $serveSpaIndex();
});