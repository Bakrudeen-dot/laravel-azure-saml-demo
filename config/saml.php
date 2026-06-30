<?php

return [

    'strict' => true,
    'debug' => true,

    'sp' => [

        'entityId' => env('SAML_SP_ENTITY_ID'),

        'assertionConsumerService' => [
            'url' => env('SAML_SP_ACS'),
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
        ],

        'singleLogoutService' => [
            'url' => env('SAML_SP_SLS'),
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        ],

        'x509cert' => file_get_contents(storage_path('certs/sp.crt')),
        'privateKey' => file_get_contents(storage_path('certs/sp.key')),
    ],

    'idp' => [

        'entityId' => env('SAML_IDP_ENTITY'),

        'singleSignOnService' => [
            'url' => env('SAML_IDP_SSO'),
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        ],

        'singleLogoutService' => [
            'url' => env('SAML_IDP_SLO'),
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        ],

        'x509cert' => env('SAML_IDP_CERT'),

    ],

];