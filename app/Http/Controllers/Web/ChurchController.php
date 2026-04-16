<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Church;
use Illuminate\Http\Request;

class ChurchController extends Controller
{
    public function create()
    {
        $churchColor = '#10b981';
        $churchColorDark = '#059669';
        
        return view('super-admin.churches.create', compact('churchColor', 'churchColorDark'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:churches,code|max:50',
            'logo' => 'nullable|image|max:2048',
            'primary_color' => 'required|string',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        Church::create($validated);

        return back()->with('success', 'Church created successfully!');
    }
}