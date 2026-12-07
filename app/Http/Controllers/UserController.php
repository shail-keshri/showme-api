<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(\App\Models\User $user)
    {
        return $user->loadCount(['posts', 'followers', 'following']);
    }
}
