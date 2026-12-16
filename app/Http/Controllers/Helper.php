<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Helper
{
    public function strapiRequest($url, $data = [], $method = 'get', $headers = [])
    {
        $url = env('API_BASE_POSTFIX_URL') . $url;

        try {
            /**
             * Request
             */
            $response = Http::withToken(env('STRAPI_API_FULL_ACCESS_TOKEN'))
                ->{$method}($url, $data);
        
            if ($response->status() == 200 || $response->status() == 201) {
                return $response->json();
            }

            return [
                'status'  => $response['error']['status'] ?? 500,
                'error'   => $response['error']['message'] ?? 'Internal server error',
                'details' => $response['error']['details'] ?? null,
            ];
        } catch (\Exception $e) {
            /**
             * Log error
             */
            Log::info('Strapi: '. json_encode([
                'message' => $e->getMessage(),
                'error'   => $e
            ]));

            return [
                'status'  => 422,
                'error' => $e->getMessage(),
            ];
        }
    }
}
