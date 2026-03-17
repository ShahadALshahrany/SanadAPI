<?php

namespace App\Http\Controllers;

use App\Models\HelpRequest;
use Illuminate\Http\Request;

class HelpRequestController extends Controller
{
    public function index(Request $request)
    {
        $helpRequests = HelpRequest::with(['user', 'category'])
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json($helpRequests, 200);
    }

    public function store(Request $request)
    {
        $fields = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'needed_at' => 'nullable|date',
        ]);

        $helpRequest = HelpRequest::create([
            'user_id' => $request->user()->id,
            'category_id' => $fields['category_id'],
            'title' => $fields['title'],
            'description' => $fields['description'],
            'status' => $fields['status'] ?? 'pending',
            'location' => $fields['location'] ?? null,
            'needed_at' => $fields['needed_at'] ?? null,
        ]);

        return response()->json($helpRequest, 201);
    }

    public function show(Request $request, string $id)
    {
        $helpRequest = HelpRequest::with(['user', 'category'])
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (!$helpRequest) {
            return response()->json(['message' => 'Request not found'], 404);
        }

        return response()->json($helpRequest, 200);
    }

    public function update(Request $request, string $id)
    {
        $helpRequest = HelpRequest::where('user_id', $request->user()->id)->find($id);

        if (!$helpRequest) {
            return response()->json(['message' => 'Request not found'], 404);
        }

        $fields = $request->validate([
            'category_id' => 'sometimes|required|exists:categories,id',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'status' => 'sometimes|required|string',
            'location' => 'nullable|string|max:255',
            'needed_at' => 'nullable|date',
        ]);

        $helpRequest->update($fields);

        return response()->json($helpRequest, 200);
    }

    public function destroy(Request $request, string $id)
    {
        $helpRequest = HelpRequest::where('user_id', $request->user()->id)->find($id);

        if (!$helpRequest) {
            return response()->json(['message' => 'Request not found'], 404);
        }

        $helpRequest->delete();

        return response()->json([
            'message' => 'Request deleted successfully'
        ], 200);
    }
}