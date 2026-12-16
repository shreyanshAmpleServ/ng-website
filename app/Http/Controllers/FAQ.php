<?php

namespace App\Http\Controllers;

class FAQ extends Controller
{
    public $faqs = [];

    public function __construct(){
        $response =  app(Helper::class)->strapiRequest('/faqs', [
            'pagination' => [
                'pageSize' => 100
            ]
        ]);

        if (empty($response['error'])) {
            $this->faqs = $response['data'] ?? [];
        }
    }

    public function index() {
        return view('pages.faq', ['faqs' => $this->faqs]);
    }
}
