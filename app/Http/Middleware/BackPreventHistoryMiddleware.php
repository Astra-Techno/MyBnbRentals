<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BackPreventHistoryMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       // $response = $next($request);
       // return $response->header('Cache-Control','nocache, no-store, max-age=0, must-revalidate')
         //   ->header('Pragma','no-cache')
         //   ->header('Expires','Sun, 02 Jan 1990 00:00:00 GMT');
    //       $response = $next($request);
    //      $response->headers->set('Access-Control-Allow-Origin' , '*');
    //      $response->headers->set('Access-Control-Allow-Methods', 'POST, GET, OPTIONS, PUT, DELETE');
    //      $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization, X-Requested-With, Application');
    //   return $response;
    $response = $next($request);
    if ($response instanceof \Symfony\Component\HttpFoundation\BinaryFileResponse) {
       $response->headers->set('Cache-Control', 'nocache, no-store, max-age=0, must-revalidate');
       $response->headers->set('Pragma', 'no-cache');
       $response->headers->set('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
     } else {
    // Set headers for other types of responses
    $response->headers->set('Cache-Control', 'nocache, no-store, max-age=0, must-revalidate');
    $response->headers->set('Pragma', 'no-cache');
    $response->headers->set('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
     }
    $response->headers->set('Access-Control-Allow-Origin', '*');
    $response->headers->set('Access-Control-Allow-Methods', 'POST, GET, OPTIONS, PUT, DELETE');
    $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization, X-Requested-With, Application');

    // Return the modified response
    return $response;
     
    }
}
