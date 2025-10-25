<?php

namespace Rajentrivedi\LocalMail\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Rajentrivedi\LocalMail\LocalMail
 */
class LocalMail extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Rajentrivedi\LocalMail\LocalMail::class;
    }
}
