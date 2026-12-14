<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMember
{
    /**
     * Fitur khusus member: non-member diarahkan ke halaman member.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user?->isAdmin() && ! $user?->isMember()) {
            return redirect()
                ->route('member.index')
                ->with('member_notice', 'Fitur Buat CV ATS khusus untuk member.');
        }

        return $next($request);
    }
}
