<?php

namespace App\Services;

use OneLogin\Saml2\Auth;

class SamlService
{
    public function auth()
    {
        return new Auth(config('saml'));
    }
}