<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\UpdateSubjectRequest;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with(['schoolClass', 'quizzes'])
            ->withCount(['subtopics', 'quizzes'])
            ->orderBy('sort_order')
            ->get();
        $classes = SchoolClass::orderBy('sort_order')->get();

        return view('admin.subjects.index', compact('subjects', 'classes'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('sort_order')->get();

        return view('admin.subjects.create', compact('classes'));
    }

    public function store(StoreSubjectRequest $request)
    {
        Subject::create($request->validated());

        return redirect()->route('admin.subjects.index')->with('success', 'Materi ditambahkan.');
    }

    public function show(Subject $subject)
    {
        $subject->load(['schoolClass', 'quizzes']);

        return view('admin.subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        $classes = SchoolClass::orderBy('sort_order')->get();

        return view('admin.subjects.edit', compact('subject', 'classes'));
    }

    public function update(UpdateSubjectRequest $request, Subject $subject)
    {
        $subject->update($request->validated());

        return redirect()->route('admin.subjects.index')->with('success', 'Materi diperbarui.');
    }

    public function destroy(Subject $subject)
    {
        DB::transaction(function () use ($subject) {
            foreach ($subject->subtopics as $subtopic) {
                $subtopic->slides()->delete();
                $subtopic->delete();
            }

            $subject->quizzes()->delete();
            $subject->delete();
        });

        return back()->with('success', 'Materi dan seluruh konten terkait berhasil dihapus.');
    }
}
