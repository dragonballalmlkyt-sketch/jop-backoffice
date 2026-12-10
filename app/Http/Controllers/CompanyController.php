<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyRequest;
use App\Http\Requests\EditCompanyRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;

class CompanyController extends Controller
{

    public function index(Request $request)
    {
        
        $quary = Company::latest();


        if($request->input('archived')) {
            $quary->onlyTrashed();
        }


        $companies = $quary->paginate(10)->onEachSide(1);
        return view('companies.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyRequest $request)
    {
        $validated = $request->validated();
        
        $owner = User::create([
            'name' => $validated['owner_name'],
            'email' => $validated['owner_email'],
            'password' => $validated['owner_password'],
            'role' => 'company-owner',
        ]);

        if(!$owner) {
            return redirect()->back()->with('error', 'Failed to create company owner.');
        }

        $company = Company::create([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'industry' => $validated['industry'],
            'website' => $validated['website'] ?? null,
            'ownerId' => $owner->id,
        ]);

        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(?string $id = null)
    {
        if ($id !== null) {
            $company = Company::findOrFail($id);
        } else {
            $company = Company::where('ownerId', auth()->id())->firstOrFail();
        }

        return view('companies.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(?string $id = null)
    {
        

        if($id === null) {
            $company = Company::where('ownerId', auth()->id())->firstOrFail();
        } else {
            $company = Company::findOrFail($id);
        }
        return view('companies.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EditCompanyRequest $request, ?string $id = null)
    {



        $validated = $request->validated();

        $company = $this->getCompany($id);

        $company->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'industry' => $validated['industry'],
            'website' => $validated['website'] ?? null,
        ]);

        $company->owner->update([
            'name' => $validated['owner_name'],
            'password' => $validated['owner_password'] ?? $company->owner->password, // Keep the old password if not provided
        ]);


        if($id === null) {
            return redirect()->route('mycompany.show')->with('success', 'Company updated successfully.');
        }

        
        if (!$company || !$company->owner ) {
            return redirect()->back()->with('error', 'Failed to update company.');
        }

        return redirect()->route('companies.index')->with('success', 'Company updated successfully.');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $company = Company::findOrFail($id);
        $company->delete();
        return redirect()->route('companies.index')->with('success', 'Company Archived successfully.');
    }

     public function restore(string $id)
    {
        $company = Company::withTrashed()->findOrFail($id);
        $company->restore();
        return redirect()->route('companies.index', ['archived' => true])->with('success', 'Company restored successfully.');
    }

    private function getCompany(?string $id = null): Company
    {
        if ($id !== null) {
            return Company::findOrFail($id);
        }

        return Company::where('ownerId', auth()->id())->first();
    }
}
