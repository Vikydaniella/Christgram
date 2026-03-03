<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Http\Requests\CreateChurchRequest;
use App\Http\Requests\UpdateChurchRequest;
use App\Http\Resources\ChurchResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class ChurchController extends Controller
{
    public function store(CreateChurchRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $church = Church::create($data);

        return response()->json([
            'message' => 'Church created successfully',
            'church' => new ChurchResource($church),
        ], 201);
    }

    public function show($id)
    {
        $church = Church::withCount('users')->findOrFail($id);

        return response()->json([
            'church' => new ChurchResource($church),
        ]);
    }

    public function update(UpdateChurchRequest $request, $id)
    {
        $church = Church::findOrFail($id);

        if ($church->id !== auth()->user()->church_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $church->update($data);

        return response()->json([
            'message' => 'Church updated successfully',
            'church' => new ChurchResource($church),
        ]);
    }

    public function join(Request $request)
    {
        $request->validate([
            'church_code' => 'required|exists:churches,code',
        ]);

        $church = Church::where('code', $request->church_code)->first();

        if (!$church->is_active) {
            return response()->json(['message' => 'Church is not active'], 400);
        }

        $user = auth()->user();
        $user->update(['church_id' => $church->id]);

        return response()->json([
            'message' => 'Joined church successfully',
            'church' => new ChurchResource($church),
        ]);
    }

    public function members($id)
    {
        $church = Church::findOrFail($id);

        $members = $church->users()->paginate(20);

        return UserResource::collection($members);
    }
}