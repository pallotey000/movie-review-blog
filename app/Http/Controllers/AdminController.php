<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Movie;
use App\Models\Contact;

class AdminController extends Controller
{
    public function index()
    {
        $totalMovies = Movie::count();
        $totalUsers = User::count();
        $totalMessages = Contact::count();

        return view('admin.dashboard', compact('totalMovies', 'totalUsers', 'totalMessages'));
    }
    
}
