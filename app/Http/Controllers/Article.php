<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;

class Article extends Controller
{
    public $sidebarBuildTree = [];

    public $helper;

    public function __construct(){
        /**
         * Create Helper instance
         */
        $this->helper = app(Helper::class);
    }

    public function index($slug) {
        // dd($slug);
        $response = $this->helper->strapiRequest('/articles', [
            "filters" => [
                "slug" => [
                    "\$eq" => $slug
                ]
            ],

            "populate" => [
                "cover" => true,
                "seo" => [
                    "populate" => "*"
                ],
                "blocks" => [
                    "populate" => "*"
                ]
            ]
        ]);

        if (! empty($response['error'])
            || empty($article = Arr::first($response['data'] ?? []))) {
            abort(404);
        }

        return view('render-article', compact('article'));
    }
}
