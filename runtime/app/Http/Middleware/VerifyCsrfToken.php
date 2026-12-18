<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'iclock/*',
        'iclock*',
        'api/iclock/*',
        'api/iclock*',
        'api/biometric/*',
        'api/biometric*',
        'cdata*',
        'getrequest*',
        'devicecmd*',
        'fdata*',
        'registry*',
    ];
}
