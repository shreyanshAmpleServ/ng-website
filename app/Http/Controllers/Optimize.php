<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;

class Optimize extends Controller
{
    function index() {
        // If token does'nt match then abort
        if (empty(env('STRAPI_API_FULL_ACCESS_TOKEN'))
            || request('access-token') !== env('STRAPI_API_FULL_ACCESS_TOKEN')
        ) {
            abort(404);
        }

        Cache::forget('global-entities');
         
        Cache::forget('quick-links');
        
        echo "Request has been proceed. \n";
    }
}
