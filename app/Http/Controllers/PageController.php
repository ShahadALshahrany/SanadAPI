<?php

namespace App\Http\Controllers;

use App\Models\HelpRequest;

class PageController extends Controller
{
    public function home()
    {
        return view('dashboard');
    }

    public function loginPage()
    {
        return view('login');
    }

    public function registerPage()
    {
        return view('register');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function helpRequests()
    {
        $requests = HelpRequest::all();
        return view('help-requests', compact('requests'));
    }
public function createHelpRequest()
{
    $categories = \App\Models\Category::all();
    return view('create-help-request', compact('categories'));
}
}