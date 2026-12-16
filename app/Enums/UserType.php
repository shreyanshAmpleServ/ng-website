<?php
namespace App\Enums;

class UserType 
{
    const CLIENT = "Client";
    const ON_BOARDING = "On Boarding";

    public static function allUserTypes()
    {
        return [static::CLIENT, static::ON_BOARDING];
    }
}