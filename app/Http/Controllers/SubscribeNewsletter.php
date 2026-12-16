<?php

namespace App\Http\Controllers;

class SubscribeNewsletter extends Controller
{
    public $helper;

    /**
     * Inilize contruct.
     */
    public function __construct(){
        /**
         * Create Helper instance
         */
        $this->helper = app(Helper::class);
    }

    public function store() {
        $response = $this->helper->strapiRequest('/newsletters', [
            'data' => request()->only([
                'email',
            ])
        ], 'post');

        if (! empty($response['error'])) {
            return response($response, 422);
        }

        return response($response);
    }
}