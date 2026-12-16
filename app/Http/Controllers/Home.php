<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;

class Home extends Controller
{
    public $homePage = [];

    public function __construct(){
        $response = app(Helper::class)->strapiRequest('/article-types', [
            "filters" => [
                "type" => "Home"
            ],

           "populate" => [
                "articles" => [
                    "populate" => [
                        "cover" => true,
                        "blocks" => [
                            "populate" => "*"
                        ]
                    ]
                ]
           ]
        ]);

        if (empty($response['error'])) {
            $this->homePage = Arr::first($response['data'] ?? []);
        }
    }

    public function index() {
        return view('pages.home', ['homePage' => $this->homePage]);
    }
}
