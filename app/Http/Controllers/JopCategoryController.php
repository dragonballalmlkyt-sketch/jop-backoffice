<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobCategoryRequest;
use Illuminate\Http\Request;
use App\Models\JobCatgory;
use App\Http\Requests\EditCategoryRequest;

class JopCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
        $quary = JobCatgory::latest();


        if($request->input('archived')) {
            $quary->onlyTrashed();
        }

        $categories = $quary->paginate(10)->onEachSide(1);
        return view('job-category.index', compact('categories'));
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
    public function store(JobCategoryRequest $request)
    {
        $validated = $request->validated();
        JobCatgory::create($validated);
        return redirect()->route('job-categories.index')->with('success', 'Job category created successfully.');
    }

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
        $category = JobCatgory::findOrFail($id);
        return view('job-category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EditCategoryRequest $request, string $id)
    {
        $category = JobCatgory::findOrFail($id);
        $category->update($request->validated());
        return redirect()->route('job-categories.index')->with('success', 'Job category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = JobCatgory::findOrFail($id);
        $category->delete();
        return redirect()->route('job-categories.index')->with('success', 'Job category Archived successfully.');
    }

     public function restore(string $id)
    {
        $category = JobCatgory::withTrashed()->findOrFail($id);
        $category->restore();
        return redirect()->route('job-categories.index', ['archived' => true])->with('success', 'Job category restored successfully.');
    }
    
}
