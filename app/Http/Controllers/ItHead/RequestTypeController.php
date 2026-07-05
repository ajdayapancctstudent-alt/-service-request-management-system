<?php
namespace App\Http\Controllers\ItHead;

use App\Http\Controllers\Controller;
use App\Models\RequestType;
use Illuminate\Http\Request;

class RequestTypeController extends Controller
{
    public function index()
    {
        $types = RequestType::orderBy('name')->get();
        return view('it-head.request-types', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'priority_level' => 'required|integer|between:1,4',
        ]);

        RequestType::create($request->only('name', 'description', 'priority_level'));

        return back()->with('success', 'Request type added.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'priority_level' => 'required|integer|between:1,4',
        ]);

        RequestType::findOrFail($id)->update(
            $request->only('name', 'priority_level', 'is_active')
        );

        return back()->with('success', 'Request type updated.');
    }
}