<?php
namespace App\Http\Controllers\ItHead;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('users')->orderBy('name')->get();
        return view('it-head.departments', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'location' => 'nullable|string|max:150',
            'contact_number' => 'nullable|string|max:20',
        ]);

        Department::create($request->only('name', 'location', 'contact_number'));

        return back()->with('success', 'Department added successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'location' => 'nullable|string|max:150',
            'contact_number' => 'nullable|string|max:20',
        ]);

        Department::findOrFail($id)->update(
            $request->only('name', 'location', 'contact_number')
        );

        return back()->with('success', 'Department updated.');
    }

    public function destroy($id)
    {
        $dept = Department::withCount('users')->findOrFail($id);

        if ($dept->users_count > 0) {
            return back()->with('error', 'Cannot delete — department has users assigned to it.');
        }

        $dept->delete();
        return back()->with('success', 'Department deleted.');
    }
}