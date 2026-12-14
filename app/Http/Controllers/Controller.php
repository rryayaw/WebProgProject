<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    // Adds $this->authorize('update', $model), which checks the model's
    // policy and returns a 403 when it fails.
    use AuthorizesRequests;
}
