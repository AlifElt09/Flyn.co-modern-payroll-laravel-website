<?php

namespace App\Http\Controllers;

use App\Models\CompanyLogo;
use Illuminate\Http\Request;

class CompanyLogoController extends Controller
{
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'super_admin') {
            abort(403);
        }

        $request->validate([
            'name' => 'nullable|string|max:255',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $path = $request->file('logo')->store('company_logos', 'public');

        CompanyLogo::create([
            'name' => $request->name,
            'image_path' => $path,
        ]);

        return back()->with('success', 'Company logo uploaded successfully.');
    }
}
