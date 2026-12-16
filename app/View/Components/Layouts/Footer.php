<?php

namespace App\View\Components\Layouts;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Http\Controllers\Helper;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use App\View\Components\Layouts\Header;

class Footer extends Component
{
    public $helper;

    public $caches;

    public $globalEntities = [];

    public $headerBuildTreeResponse = [];

    /**
     * Create a new component instance.
     */
    public function __construct(){
        // Cache forget and fetch untill data not found.
        if (empty(Cache::get('global-entities')) || 1) {
            Cache::forget('global-entities');
        }

        // Cache GlobalEnities
        Cache::remember('global-entities', 60 * 60, function() {
            $response = app(Helper::class)->strapiRequest('/global-entities', [
                "populate" => "*",
                "pagination" => [
                    "pageSize"=> 999999999,
                ]
            ]);

            if (empty($response['error'])) {
                return $response['data'];
            }

            return [];
        });

        // Cache forget and fetch untill data not found.
        if (empty(Cache::get('quick-links')) || 1) {
            Cache::forget('quick-links');
        }

        // Cache Quick links
        Cache::remember('quick-links', 60 * 60, function() {
            $response = app(Helper::class)->strapiRequest('/article-types', [
                "filters" => [
                    "type" => "QuickLinks"
                ],

                "populate" => "*"
            ]);

            if (empty($response['error'])) {
                return Arr::first($response['data'] ?? []);
            }

            return [];
        });

        $this->headerBuildTreeResponse = app(Header::class)->getHeaderBuildTreeResponse();
    // dd(Cache::get('quick-links'));
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.layouts.footer');
    }

    /**
     * TODO: Add more functionalites
     */
    public function findCacheValues() {
         
    }
}
