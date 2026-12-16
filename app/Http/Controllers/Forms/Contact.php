<?php

namespace App\Http\Controllers\Forms;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Helper;

class Contact extends Controller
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

    /**
     * Index feedback page.
     */
    public function index()
    {
        return view('pages.contact');
    }

    public function store()
    {
        $additional = [];

        $response = $this->helper->strapiRequest('/contacts', [
            'data' => array_merge(request()->except([
                '_token',
            ]), $additional)
        ], 'post');

        if (! empty($response['error'])) {
            return response($response, 422);
        }

        return response($response);
    }

    /**
     * Update and format atrributes.
     * NOTE:: Use if need to render dynamic form fields.
     */
    public function modifiedAttributes($schema)
    {
        foreach ($schema['attributes'] as $field => $attribute) {
            switch ($attribute['type']) {
                case 'string':
                    $attribute['type'] = 'text';
                    break;
                case 'biginteger':
                case 'integer':
                    $attribute['type'] = 'number';
                    $attribute['format'] = 'integer';
                    break;
                case 'decimal':
                    $attribute['type'] = 'number';
                    break;
                case 'enumeration':
                    $attribute['type'] = 'select';
                    break;
                case 'text':
                    $attribute['type'] = 'textarea';
                    break;
                case 'boolean':
                    $attribute['type'] = 'checkbox';
                    break;
                case 'media':
                    $attribute['type'] = 'file';
                    break;
                default:
                    break;
            }

            $this->createValidationFormat($attribute);

            $schema['attributes'][$field] = $attribute;
        }

        return $schema;
    }

    /**
     * Create validation format.
     * NOTE: There are use of call by reffernce.
     * NOTE:: Use if need to render dynamic form fields.
     */
    public function createValidationFormat(&$attribute)
    {
        $validation = [];
    
        if (array_key_exists('required', $attribute) && $attribute['required'] != false) {
            $validation[] = [
                'rule' => 'required',
            ];
        }

        if (array_key_exists('maxLength', $attribute)) {
            $validation[] = [
                'rule'  => 'maxLength',
                'value' => $attribute['maxLength'],
            ];
        }

        if (array_key_exists('minLength', $attribute)) {
            $validation[] = [
                'rule'  => 'minLength',
                'value' => $attribute['minLength'],
            ];
        }

        if (array_key_exists('format', $attribute)) {
            $validation[] = [
                'rule' => $attribute['format'],
            ];
        }

        if (array_key_exists('email', $attribute)) {
            $validation[] = [
                'rule' => 'email',
            ];
        }

        if ($attribute['type'] == 'email') {
            $validation[] = [
                'rule' => 'email',
            ];
        }

        $attribute['validationFormat'] = $validation;
    }
}
