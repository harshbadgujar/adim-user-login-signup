<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class categoryController extends Controller
{
    public function create()
{
    return view('categories.create');
}

public function store(Request $request)
{
    // validation
    $request->validate([
        'name' => 'required'
    ]);

    // create category
    Category::create([
        'name' => $request->name,
        'slug' => Str::slug($request->name),
        'description' => $request->description
    ]);

    return redirect()->back()->with('success', 'Category added successfully');
}
}