<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;

class APIController extends Controller
{
    protected function include(string $relationship): bool
    {
        $include = request()->query('include', '');

        return in_array(
            $relationship,
            explode(',', strtolower($include))
        );
    }
}