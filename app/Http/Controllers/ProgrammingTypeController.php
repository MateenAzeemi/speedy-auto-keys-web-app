<?php

namespace App\Http\Controllers;

use App\Models\ProgrammingType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgrammingTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgrammingType::query();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('procedure', 'like', '%' . $search . '%')
                    ->orWhere('message_if_locksmith', 'like', '%' . $search . '%')
                    ->orWhere('message_if_no_locksmith', 'like', '%' . $search . '%')
                    ->orWhere('image', 'like', '%' . $search . '%');
            });
        }

        // Sorting functionality
        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');

        // Validate sort column to prevent SQL injection
        $validSortColumns = ['id', 'name', 'procedure', 'message_if_locksmith', 'message_if_no_locksmith', 'image', 'created_at'];
        if (!in_array($sort, $validSortColumns)) {
            $sort = 'created_at';
        }

        // Validate direction
        $direction = in_array($direction, ['asc', 'desc']) ? $direction : 'desc';

        // Check if image is null
        if ($sort == 'image') {
            $query->whereNotNull('image');
        }

        $programmingTypes = $query->orderBy($sort, $direction)->paginate(10)->appends([
            'search' => $request->search,
            'sort' => $sort,
            'direction' => $direction
        ]);

        return view('content.admin.programming-types.view-programming-types', compact('programmingTypes'));
    }

    public function create()
    {
        return view('content.admin.programming-types.create-programming-types');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:programming_types,name',
            'procedure' => 'required|string',
            'message_if_locksmith' => 'required|string',
            'message_if_no_locksmith' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('programming_types', 'public');
        }

        ProgrammingType::create([
            'name' => strtoupper($request->name),
            'procedure' => $request->procedure,
            'message_if_locksmith' => $request->message_if_locksmith,
            'message_if_no_locksmith' => $request->message_if_no_locksmith,
            'image' => $imagePath ?? null,
        ]);

        return redirect()->route('admin.programming-types.view')
            ->with('success', 'Programming type created successfully.');
    }

    public function edit(ProgrammingType $programmingType)
    {
        return view('content.admin.programming-types.edit-programming-types', compact('programmingType'));
    }


    public function update(Request $request, ProgrammingType $programmingType)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:programming_types,name,' . $programmingType->id,
            'procedure' => 'required|string',
            'message_if_locksmith' => 'required|string',
            'message_if_no_locksmith' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('programming_types', 'public');
            $programmingType->image = $imagePath;
        }

        $programmingType->update([
            'name' => strtoupper($request->name),
            'procedure' => $request->procedure,
            'message_if_locksmith' => $request->message_if_locksmith,
            'message_if_no_locksmith' => $request->message_if_no_locksmith,
            'image' => $programmingType->image,
        ]);

        return redirect()->route('admin.programming-types.view')
            ->with('success', 'Programming type updated successfully.');
    }

    public function destroy($id)
    {
        $programmingType = ProgrammingType::findOrFail($id);

        // Delete the associated image if it exists
        if ($programmingType->image) {
            Storage::disk('public')->delete($programmingType->image);
        }

        $programmingType->delete();

        return redirect()->route('admin.programming-types.view')
            ->with('success', 'Programming type deleted successfully.');
    }
}