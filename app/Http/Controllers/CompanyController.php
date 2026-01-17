<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:superadmin');
    }

    public function index()
    {
        $companies = Company::withCount(['users', 'shortUrls'])
            ->latest()
            ->paginate(20);
            
        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:companies,name',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'is_active' => 'nullable|boolean',
        ]);

        Company::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'website' => $request->website,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('companies.index')->with('success', 'Company created successfully!');
    }

    public function show(Company $company)
    {
        $stats = [
            'total_users' => $company->users()->count(),
            'active_users' => $company->users()->where('is_active', true)->count(),
            'total_urls' => $company->shortUrls()->count(),
            'active_urls' => $company->shortUrls()->active()->count(),
            'total_clicks' => $company->shortUrls()->sum('clicks'),
        ];
        
        return view('companies.show', compact('company', 'stats'));
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:companies,name,' . $company->id,
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'is_active' => 'nullable|boolean',
        ]);

        $company->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'website' => $request->website,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('companies.index')->with('success', 'Company updated successfully!');
    }

    public function destroy(Company $company)
    {
        if ($company->users()->exists() || $company->shortUrls()->exists()) {
            return redirect()->route('companies.index')
                ->with('error', 'Cannot delete company with associated users or URLs.');
        }

        $company->delete();

        return redirect()->route('companies.index')->with('success', 'Company deleted successfully!');
    }
}
