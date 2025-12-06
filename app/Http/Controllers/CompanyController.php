<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Employee;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = Company::paginate(Company::PAGINATE);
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
    public function store(Request $request)
    {
        $data = $request->validate(Company::ValidationRules);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if (!empty($data['website'])) {
            $website = $data['website'];
            $website = preg_replace('/^(https?:\/\/)/i', '', $website);
            $data['website'] = 'https://' . $website;
        }

        Company::create($data);

        $perPage = Company::PAGINATE;
        $currentTotalRecords = Company::count();
        $newPage = ceil(($currentTotalRecords + 1) / $perPage);

        return redirect()->route('companies.index', ['page' => $newPage])->with('success', $request->name . ' has been created successfully!');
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
    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        $data = $request->validate(Company::ValidationRules);

        if ($request->input('delete_logo') == '1' && $company->logo) {
            Storage::disk('public')->delete($company->logo);
            $data['logo'] = null;
        }

        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if (!empty($data['website'])) {
            $website = $data['website'];
            $website = preg_replace('/^(https?:\/\/)/i', '', $website);
            $data['website'] = 'https://' . $website;
        }

        $company->update($data);

        $page = $request->input('page');

        if ($page) {
            return redirect()->route('companies.index', ['page' => $page])
                ->with('success', 'Company Info updated successfully!');
        }

        return redirect()->route('companies.index')->with('success', $company->name . ' information updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        $company->delete();

        if ($company->logo) {
            Storage::disk('public')->delete($company->logo);
        }

        return redirect()->route('companies.index')->with('success', $company->name . ' deleted successfully.');
    }

    /**
     * Custom API Method
     */
    public function getCompanyEmployees(Request $request)
    {
        if ($request->user_id) {
            $user_id = $request->user_id;
            $user = Employee::where('id', $user_id)->first();
            $company_id = $user->company_id;
        } else {
            $company_id = $request->company_id;
        }

        $company = Company::select('id', 'name', 'email', 'logo', 'website')->with('employees')->findOrFail($company_id);

        if (!$company){
            return response()->json([
                'success' => false,
                'message' => 'Company not found',
                'data' => null
            ], 404, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        }

        $company->employee_count = $company->employees->count();

        return response()->json($company, 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | ENT_NOQUOTES);
    }
}
