<?php

namespace App\Http\Controllers;

class Booking extends Controller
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

    public function index()
    {
        return view('pages.booking');
    }

    public function store()
    {
        request()->validate([
            'date' => 'nullable|date_format:Y-m-d',
            'time' => 'nullable|date_format:H:i'
        ], [
          'date_format' => 'Invalide :attribute',
        ]);

        $additional = [];

        $response = $this->helper->strapiRequest('/bookings', [
            'data' => array_merge(request()->except([
                '_token',
            ]), $additional)
        ], 'post');

        if (! empty($response['error'])) {
            return response($response, 422);
        }

        return response($response);
    }

    public function success()
    {
        return view('pages.booking-success');
    }
}
