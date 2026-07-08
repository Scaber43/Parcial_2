<?php
use Laravel\Fortify\Features;

return [
    'guard'     => 'web',
    'middleware' => ['web'],
    'passwords'  => 'users',
    'username'   => 'email',
    'email'      => 'email',
    'home'       => '/perfil',
    'prefix'     => '',
    'domain'     => null,
    'views'      => true,
    'features'   => [
        Features::registration(),
        Features::resetPasswords(),
        Features::twoFactorAuthentication([
            'confirm'        => true,
            'confirmPassword' => true,
        ]),
    ],
    'limitTTL' => 900,
];
