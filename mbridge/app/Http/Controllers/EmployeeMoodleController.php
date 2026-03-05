<?php

namespace App\Http\Controllers;

use App\Models\EmployeeMoodle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeMoodleController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|uuid|unique:employee_moodle,id',
            'username' => 'required|string|unique:employee_moodle,username',
            'emp_number' => 'nullable|string',
            'emp_id' => 'nullable|string',
            'init_password' => 'required|string',
            'personal_email' => 'required|email',
            'corporate_email' => 'nullable|email',
            'city' => 'nullable|string',
            'timezone' => 'nullable|string',
            'emp_position' => 'nullable|string',
            'sex' => 'required|in:male,female',
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'fullname' => 'required|string',
            'worklocation' => 'nullable|string',
            'emp_active_status' => 'boolean',
            'emp_status' => 'nullable|string',
            'area_outlet' => 'nullable|string',
            'regional_manager_name' => 'nullable|string',
        ]);

        $employee = EmployeeMoodle::create($validated);

        return response()->json(['message' => 'Employee created successfully', 'data' => $employee], 201);
    }

    public function update(Request $request, $id)
    {
        $employee = EmployeeMoodle::findOrFail($id);

        $validated = $request->validate([
            'username' => ['sometimes', 'string', Rule::unique('employee_moodle', 'username')->ignore($employee->id)],
            'emp_number' => 'nullable|string',
            'emp_id' => 'nullable|string',
            'init_password' => 'sometimes|string',
            'personal_email' => 'sometimes|email',
            'corporate_email' => 'nullable|email',
            'city' => 'nullable|string',
            'timezone' => 'nullable|string',
            'emp_position' => 'nullable|string',
            'sex' => 'sometimes|in:male,female',
            'first_name' => 'sometimes|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'fullname' => 'sometimes|string',
            'worklocation' => 'nullable|string',
            'emp_active_status' => 'boolean',
            'emp_status' => 'nullable|string',
            'area_outlet' => 'nullable|string',
            'regional_manager_name' => 'nullable|string',
        ]);

        $employee->update($validated);

        return response()->json(['message' => 'Employee updated successfully', 'data' => $employee]);
    }
}
