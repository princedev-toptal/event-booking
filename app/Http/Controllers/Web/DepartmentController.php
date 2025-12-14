<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Department\CreateDepartmentRequest;
use App\Http\Requests\Department\UpdateDepartmentRequest;
use App\Models\Branch;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(Request $request): View
    {
        $departments = Department::query()
            ->with('branch')
            ->searchByTitle($request->get('search'), 'name')
            ->filterByDate($request->get('from'), $request->get('to'))
            ->latest()
            ->paginate($request->get('per_page', 15));

        return view('departments.index', compact('departments'));
    }

    public function create(): View
    {
        $branches = Branch::all();
        return view('departments.create', compact('branches'));
    }

    public function store(CreateDepartmentRequest $request): RedirectResponse
    {
        Department::create($request->validated());

        return redirect()->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department): View
    {
        $department->load('branch');
        return view('departments.show', compact('department'));
    }

    public function edit(Department $department): View
    {
        $branches = Branch::all();
        return view('departments.edit', compact('department', 'branches'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->update($request->validated());

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}

