<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() {
        return view('users.liste');
    }
    public function categories() {
        return 'Liste des categories';
    }
}
