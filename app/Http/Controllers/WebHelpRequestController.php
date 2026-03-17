<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HelpRequest;

class WebHelpRequestController extends Controller
{
    public function store(Request $request)
    {
        HelpRequest::create([
            'user_id' => 1,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'location' => $request->location,
            'needed_at' => $request->needed_at,
        ]);

        return redirect('/help-requests');
    }
}