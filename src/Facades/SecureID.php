<?php

namespace Jankado\SecureID\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

class SecureID extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'secureid';
    }
}
