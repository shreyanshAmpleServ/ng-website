<?php

use \League\CommonMark\CommonMarkConverter;
use Illuminate\Support\Arr;

function getColumnInDigit($value) {
    $digit = $value;

    switch ($value) {
        case "Half - (Column - 6)":
            $digit = 6;
            break;
        case "Full - (Column - 12)":
            $digit = 12;
            break;
        case "Column-2":
            $digit = 2;
            break;
        case "Column-3":
            $digit = 3;
            break;
        case "Column-4":
            $digit = 4;
            break;
        case "Column-5":
            $digit = 5;
            break;
        case "Column-7":
            $digit = 7;
            break;
        case "Column-8":
            $digit = 8;
            break;
        case "Column-9":
            $digit = 9;
            break;
        case "Column-10":
            $digit = 10;
            break;
        case "Column-11":
            $digit = 11;
            break;
        default:
            break;
    }

    return $digit;
}

function markdownToHTML($dynamicContent, $default = null, $additional = []) {
    if (empty($dynamicContent)) {
        return $default;
    }

    if (gettype($dynamicContent) != "array") {
        $modified = $dynamicContent;

        if (empty($additional['isfontSizeEnabled'])) {
            // Disable attribute values
            $modified = preg_replace('/font-size:/i', '', $dynamicContent);
        }

        return (new CommonMarkConverter())->convertToHtml($modified);
    }

    if (! empty($dynamicContent['richText'])) {
        $modified = $dynamicContent['richText'];

        if (empty($additional['isfontSizeEnabled'])) {
            // Disable attribute values
            $modified = preg_replace('/font-size:/i', '', $dynamicContent['richText']);
        }

        return (new CommonMarkConverter())->convertToHtml($modified);
    }

    if (! empty($default) && empty($dynamicContent['value'])) {
        return $default;
    }
    
    return $dynamicContent['value'];
}

function getGlobalEntities($keys, $searchSubStringInKey = false) {
    $filtered = array_values(array_filter(cache('global-entities') ?? [], function($record) use ($keys, $searchSubStringInKey) {
        // Filter if key is array and sub string search is false
        if (is_array($keys) && ! $searchSubStringInKey) {
            return in_array($record['key'], $keys);
        }

        // Filter if key is array and sub string search is true
        if (is_array($keys) 
            && $searchSubStringInKey 
            && isSubstringContainInArray($record['key'], $keys)
        ) {
            return true;
        }
    }));

    // Sort
    usort($filtered, function($a, $b) {
        return strcmp($a["order"], $b["order"]);
    });

    return collect($filtered)->keyBy('key')->toArray();
}

// Get global entity records corressponding keys.
function getGlobalEntity($key, $searchSubStringInKey = false) {
    $filtered = array_values(array_filter(cache('global-entities') ?? [], function($record) use ($key, $searchSubStringInKey){
        // Filter if key is not array and sub string search is false
        if (! is_array($key) && ! $searchSubStringInKey) {
            return $record['key'] == $key;
        }

        // Filter if key is not array and sub string search is true
        if (! is_array($key) && $searchSubStringInKey) {
            return str_contains($record['key'], $key);
        }

        return false;
    }));

    // Return first record if key is not array and sub string search is false
    if (! $searchSubStringInKey) {
        return Arr::first($filtered ?? []);
    }

    // Sort
    usort($filtered, function($a, $b) {
        return strcmp($a["order"] ?? 0, $b["order"] ?? 0);
    });

    return collect($filtered)->keyBy('key')->toArray();
}

function isSubstringContainInArray($key, $neddles) {
    foreach ($neddles as $neddle) {
        if(str_contains($key, $neddle)) {
            return true;

            break;
        }
    }
}

function defaultSocialAccountIcons($accountKey) {
        switch ($accountKey) {
        case 'social_account_facebook':
            return '<i class="fab fa-facebook-f" style="width:50px !important;height:50px !important"></i>';
            break;
        case 'social_account_instagram':
            return '<i class="fab fa-instagram" style="width:50px !important;height:50px !important"></i>';
            break;
        case 'social_account_twitter':
            return '<i class="fab fa-twitter" style="width:50px !important;height:50px !important"></i>';
            break;
        case 'social_account_linkedin':
            return '<i class="fab fa-linkedin-in" style="width:50px !important;height:50px !important"></i>';
            break;
        case 'social_account_youtube':
            return '<i class="fab fa-youtube" style="width:50px !important;height:50px !important"></i>';
        default:
            return '<i class="fa-solid fa-globe" style="width:50px !important;height:50px !important"></i>';
            break;
        }
}

function getCompanyLogoUrl() {
    $companyLogoDetail = getGlobalEntity('company_logo');
    
    return $logoUrl = ! empty($companyLogoDetail) ? (
            ! empty($companyLogoDetail['singleMedia']) 
                    ? (env('API_BASE_URL') . $companyLogoDetail['singleMedia']['url'])
                    : asset('images/logo.png')
            ) : asset('images/logo.png');
}

function onBoardingUser($column = null) {
    if (! empty($column)) {
        return onBoardingUser()[$column];
    }

    return session()->get("on_boarding_user");
}