<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SellerAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || auth()->user()->role !== 'seller') {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthorized: Seller access only'
            ], 403);
        }

        return $next($request);
    }
}
