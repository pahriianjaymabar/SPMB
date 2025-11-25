<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AllowLargeUploads
{
    public function handle(Request $request, Closure $next)
    {
        // Set PHP limits for this request
        ini_set('upload_max_filesize', '50M');
        ini_set('post_max_size', '60M');
        ini_set('max_execution_time', '600');
        ini_set('max_input_time', '600');
        ini_set('memory_limit', '512M');
        
        return $next($request);
    }
}