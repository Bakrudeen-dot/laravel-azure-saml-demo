<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SamlService;
use OneLogin\Saml2\Settings;

class SamlController extends Controller
{
    public function login(SamlService $service)
    {
        return redirect($service->auth()->login(null, [], false, false, true));
    }

    public function acs(SamlService $service)
    {
        $auth = $service->auth();

        $auth->processResponse();

        if ($auth->isAuthenticated()) {

            session([
                'user' => $auth->getAttributes(),
                'name' => $auth->getNameId()
            ]);

            return redirect('/dashboard');
        }

        abort(401, 'Authentication Failed');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/');
    }

    public function metadata()
    {
        $settings = new Settings(config('saml'));

        return response(
            $settings->getSPMetadata(),
            200,
            ['Content-Type' => 'text/xml']
        );
    }
}