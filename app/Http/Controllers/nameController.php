<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\stories;

class nameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $display_names=Name::all();
        return view('display', compact('display_names'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('welcome');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        ///////validate muna
       $validated= $request-> validate([
            'user_name' => 'required',
            'user_age'=>'required|integer',
            'user_address'=>'required'
        ]);

        Name::create([
            'name'=>$validated['user_name'],
            'age'=>$validated['user_age'],
            'address'=>$validated['user_address']       
        ]);
    return redirect()->route('display')->with('success', 'record saved');    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
