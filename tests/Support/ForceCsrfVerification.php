<?php

namespace Tests\Support;

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

class ForceCsrfVerification extends ValidateCsrfToken
{
    protected function runningUnitTests()
    {
        return false;
    }
}