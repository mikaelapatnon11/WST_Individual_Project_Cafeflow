<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\apiResponses;

class APIController extends Controller
{

    use apiResponses;
    protected function include(string $relationship): bool
    {
        $include = request()->query('include', '');

        return in_array(
            $relationship,
            explode(',', strtolower($include))
        );
    }
}