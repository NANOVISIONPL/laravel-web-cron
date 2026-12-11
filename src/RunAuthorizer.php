<?php

namespace Nanovision\LaravelWebCron;

use Illuminate\Http\Request;

interface RunAuthorizer
{
    public function allows(Request $request): bool;
}
