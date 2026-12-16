<?php

namespace App\Http\Controllers;

use Faker\ORM\CakePHP\Populator;
use Illuminate\Support\Arr;

class Menu extends Controller
{
    public $helper;

    public function __construct(){
        /**
         * Create Helper instance
         */
        $this->helper = app(Helper::class);
    }

    public function index()
    {
        // Get slugs from url base path.
        $slugs = explode('/', request()->path());

        $lastCategoryOrEmpty = $this->fetchCategoryAndSubcategory($slugs);

        // dd($lastCategoryOrEmpty);
        if (empty($lastCategoryOrEmpty)) {
            abort(404);
        }

        $article = $lastCategoryOrEmpty['article'];

        // dd($article);
        return view('render-article', compact('article'));
    }

    public function fetchCategoryAndSubcategory($slugs)
    {
        if (empty($slugs)) {
            return;
        }

        // Create strapi query
        $query = [
            "filters" => [
                "slug" => [
                    "\$in" => $slugs
                ]
            ],

            "populate" => [
                "article" => [
                    "populate" => [
                        "cover" => true,
                        "seo" => [
                            "populate" => "*"
                        ],
                        "blocks" => [
                            "populate" => "*"
                        ]
                    ]
                ]
            ]
        ];
        
        // Strapi request: Getting Categories by their slugs.
        $response = $this->helper->strapiRequest('/categories', $query);

        if (! empty($response['error'])) {
            return [];
        }
        
        // Verified slugs
        if (count($response['data']) == count($slugs)) {
            $lastCategorySlug = Arr::first(array_slice($slugs, -1, 1));
             
            // Return last category with article
            return Arr::first($response['data'], function($category) use ($lastCategorySlug) {
                return $category['slug'] == $lastCategorySlug;
            });
        }

        return [];
    }
}
