<?php

namespace App\Http\Middleware;

use App\Models\JobPost;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureJobVisible
{
    /**
     * Lowongan yang disembunyikan moderator tidak bisa dibuka, dilamar, atau dilaporkan lagi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $job = $request->route('jobPost');

        // Cadangan bila binding model belum terjadi pada titik ini: cari sendiri berdasarkan id.
        if (! $job instanceof JobPost && is_scalar($job)) {
            $job = JobPost::query()->find($job);
        }

        abort_if($job instanceof JobPost && $job->hidden_at !== null, 404);

        return $next($request);
    }
}
