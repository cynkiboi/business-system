<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('modules.hr', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees',
            'department' => 'required',
            'position' => 'required',
            'salary' => 'required|numeric',
            'hire_date' => 'required|date',
        ]);

        Employee::create($request->all());
        return redirect('/hr')->with('success', 'Employee added successfully!');
    }

    public function destroy($id)
    {
        Employee::findOrFail($id)->delete();
        return redirect('/hr')->with('success', 'Employee deleted!');
    }
}