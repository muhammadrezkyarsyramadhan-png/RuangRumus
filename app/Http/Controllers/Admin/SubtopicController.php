<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubtopicRequest;
use App\Http\Requests\UpdateSubtopicRequest;
use App\Models\Subject;
use App\Models\Subtopic;

class SubtopicController extends Controller
{
    public function index()
    {
        $subtopics = Subtopic::with([
            'subject.schoolClass',
            'slides' => fn ($q) => $q->orderBy('sort_order'),
        ])
            ->withCount('slides')
            ->orderBy('sort_order')
            ->get();

        $subjects = Subject::with('schoolClass')
            ->orderBy('sort_order')
            ->get();

        return view('admin.subtopics.index', compact('subtopics', 'subjects'));
    }

    public function create()
    {
        $subjects = Subject::with('schoolClass')->orderBy('name')->get();

        return view('admin.subtopics.create', compact('subjects'));
    }

    public function store(StoreSubtopicRequest $request)
    {
        Subtopic::create($request->validated());

        return redirect()
            ->route('admin.subtopics.index')
            ->with('success', 'Submateri ditambahkan.');
    }

    public function show(Subtopic $subtopic)
    {
        return redirect()->route('admin.subtopics.edit', $subtopic);
    }

    public function edit(Subtopic $subtopic)
    {
        $subjects = Subject::with('schoolClass')->orderBy('name')->get();

        return view('admin.subtopics.edit', compact('subtopic', 'subjects'));
    }

    public function update(UpdateSubtopicRequest $request, Subtopic $subtopic)
    {
        $subtopic->update($request->validated());

        return redirect()
            ->route('admin.subtopics.index')
            ->with('success', 'Submateri diperbarui.');
    }

    public function destroy(Subtopic $subtopic)
    {
        $subtopic->delete();

        return back()->with('success', 'Submateri dihapus.');
    }
}
