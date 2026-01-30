<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index(Request $request) {
        $name = $request->name;
        $user = User::where('name', $name)->first();
        return view('profiles_search', compact('user'));
    }
}
