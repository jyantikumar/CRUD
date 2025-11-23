<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\stories; // <-- ADD THIS IMPORT

class storiesInfo extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stories = stories::all(); 
        return view('Reading.displayRead', compact('stories'));
        }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request)
    {
        ///////validate muna
                    $validated = $request->validate([
                    'new-title' => 'required|string|max:255', 
                    'new-duo' => 'required|string|max:255',
                    'new-status' => 'nullable|string|max:255', 
                    'new-url' => 'required|url',
                    'new-platform' => 'required|string|max:255', 
                    'new-last-chapter' => 'nullable|url', 
                    'new-progress' => 'nullable|string|max:255', 
                    'new-plot' => 'required|string',
                ]);


                Stories::create([
                    'story_title' => $validated['new-title'],
                    'story_duo' => $validated['new-duo'],
                    'story_status' => $validated['new-status'],
                    'story_url' => $validated['new-url'],
                    'story_platform' => $validated['new-platform'], 
                    'story_prevUrl' => $validated['new-last-chapter'] ?? '', 
                    'story_readingProgress' => $validated['new-progress'], 
                    'story_plot' => $validated['new-plot'],
                ]);
return redirect()->route('reading.list')->with('success', 'record saved');
            }
    
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $ff=Stories::findorfail($id);

        return view('Reading.story', compact('ff'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $ff=Stories::findorfail($id);
        return view('Reading.editStory', compact('ff'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // ADDED: Validation for update request
        $validated = $request->validate([
            'story_title' => 'required|string|max:255', 
            'story_duo' => 'required|string|max:255',
            'story_status' => 'nullable|string|max:255', 
            'story_url' => 'required|url',
            'story_platform' => 'required|string|max:255', 
            'story_prevUrl' => 'nullable|url', 
            'story_readingProgress' => 'nullable|string|max:255', 
            'story_plot' => 'required|string',
        ]);
        
        $ff=Stories::findorfail($id);
         $ff->update($validated);
        
        return redirect()->route('reading.list')->with('success', 'Story updated successfully!');
    }

        public function updateLinks(Request $request, string $id)
    {
        // Validation ONLY for the link fields
        $validated = $request->validate([
            'story_url' => 'required|url',
            'story_prevUrl' => 'nullable|url', // Can be empty
        ]);

        $story = Stories::findOrFail($id);
        // Only update the two fields that were validated
        $story->update($validated);

        // Redirect back to the story details page
        return redirect()->back()->with('success', 'Links updated successfully! 🚀');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}