<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobVacancyRequest;
use App\Models\Company;
use App\Models\JobCatgory;
use Illuminate\Http\Request;
use App\Models\JobVacancy;

class JobVacancyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $quary = JobVacancy::latest();

        if(auth()->user()->role === 'company-owner') {
            $companyId = Company::where('ownerId', auth()->user()->id)->value('id');
            $quary->where('companyId', $companyId);
        }
        

        if($request->input('archived')) {
            $quary->onlyTrashed();
        }


        $job_vacancies = $quary->paginate(10)->onEachSide(1);

        return view('job-vacancy.index', compact('job_vacancies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $companies = Company::all();
        $job_categories = JobCatgory::all();
        return view('job-vacancy.create', compact('companies', 'job_categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JobVacancyRequest $request)
    {
        $validated = $request->validated();
        JobVacancy::create([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'location' => $validated['location'],
            'salary' => $validated['salary'],
            'description' => $validated['description'],
            'companyId' => $validated['company_id'],
            'categoryId' => $validated['job_category_id'],
        ]);

        return redirect()->route('job-vacancies.index')->with('success', 'Job vacancy created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $job_vacancy = JobVacancy::findOrFail($id);
        return view('job-vacancy.show', compact('job_vacancy'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $job_vacancy = JobVacancy::findOrFail($id);
        $companies = Company::all();
        $job_categories = JobCatgory::all();
        return view('job-vacancy.edit', compact('job_vacancy', 'companies', 'job_categories'));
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
        $job_vacancy = JobVacancy::findOrFail($id);
        $job_vacancy->delete();

        return redirect()->route('job-vacancies.index')->with('success', 'Job vacancy deleted successfully.');
    }


    public function restore(string $id)
    {
        $job_vacancy = JobVacancy::withTrashed()->findOrFail($id);
        $job_vacancy->restore();

        return redirect()->route('job-vacancies.index', ['archived' => true])->with('success', 'Job vacancy restored successfully.');
    }
}
