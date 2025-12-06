<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::paginate(Employee::PAGINATE);
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $companies = Company::all();
        return view('employees.create', compact('companies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(Employee::ValidationRules);

        $phoneValue = $data['phone'] ?? '';
        if (empty($phoneValue) || strlen(preg_replace('/\D+/', '', $phoneValue)) === 0) {
            $data['phone'] = null;
            $data['phone_country'] = null;
        } else {
            $data['phone'] = preg_replace('/\D+/', '', $data['phone']);
            $e164 = '+' . ltrim($data['phone'], '+');

            try {
                $phoneObj = phone($e164, $data['phone_country']);
                if (!$phoneObj->isValid()) {
                    return back()->withErrors(['phone' => 'Invalid phone number'])->withInput();
                }
                $data['phone'] = ltrim($phoneObj->formatE164(), '+');
            } catch (\Throwable $e) {
                return back()->withErrors(['phone' => 'Invalid phone number'])->withInput();
            }
        }

        unset($data['phone_country']);
        Employee::create($data);

        $perPage = Employee::PAGINATE;
        $currentTotalRecords = Employee::count();
        $newPage = ceil(($currentTotalRecords + 1) / $perPage);

        return redirect()->route('employees.index', ['page' => $newPage])
            ->with('success', 'Employee has been created successfully!');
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
    public function edit(Employee $employee)
    {
        $companies = Company::all();
        return view('employees.edit', compact('companies', 'employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $rules = Employee::ValidationRules;

        $rules['email'] = [
            'nullable',
            'email',
            Rule::unique('employees', 'email')->ignore($employee->id),
        ];

        $data = $request->validate($rules);

        $phoneValue = $data['phone'] ?? '';
        if (empty($phoneValue) || strlen(preg_replace('/\D+/', '', $phoneValue)) === 0) {
            $data['phone'] = null;
            $data['phone_country'] = null;
        } else {
            $data['phone'] = preg_replace('/\D+/', '', $data['phone']);
            $e164 = '+' . ltrim($data['phone'], '+');

            try {
                $phoneObj = phone($e164, $data['phone_country']);
                if (!$phoneObj->isValid()) {
                    return back()->withErrors(['phone' => 'Invalid phone number'])->withInput();
                }
                $data['phone'] = ltrim($phoneObj->formatE164(), '+');
            } catch (\Throwable $e) {
                return back()->withErrors(['phone' => 'Invalid phone number'])->withInput();
            }
        }

        unset($data['phone_country']);
        $employee->update($data);

        $page = $request->input('page');

        if ($page) {
            return redirect()->route('employees.index', ['page' => $page])
                ->with('success', $employee->name . ' information updated successfully!');
        }

        return redirect()->route('employees.index')
            ->with('success', $employee->name . ' information updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee ' . $employee->first_name . ' has been successfully deleted.');
    }
}
