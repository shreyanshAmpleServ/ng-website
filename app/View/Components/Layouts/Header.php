<?php

namespace App\View\Components\Layouts;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Http\Controllers\Helper;
use Illuminate\Support\Arr;

class Header extends Component
{
    public $helper;

    public $headerBuildTreeResponse = [];

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        /**
         * Create Helper instance
         */
        $this->helper = app(Helper::class);

        /**
         * Fetch category's build tree structure.
         */
        $response = $this->helper->strapiRequest('/categories/build-tree');
        
        if (empty($response['error'])) {
            $this->headerBuildTreeResponse = $response;
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.layouts.header');
    }

    public function getHeaderBuildTreeResponse()
    {
        return $this->headerBuildTreeResponse;
    }
}
