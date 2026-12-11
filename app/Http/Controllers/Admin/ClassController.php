<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImportStudentsRequest;
use App\Http\Requests\StoreClassRequest;
use App\Http\Requests\UpdateClassRequest;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\StudentRosterImporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(): View
    {
        $classes = SchoolClass::with(['students' => function ($query) {
            $query->orderBy('name');
        }])
            ->withCount(['subjects', 'students'])
            ->orderBy('sort_order')
            ->get();

        return view('admin.classes.index', compact('classes'));
    }

    public function import(ImportStudentsRequest $request, StudentRosterImporter $importer): RedirectResponse
    {
        $count = $importer->import($request->file('file'));

        return redirect()
            ->route('admin.classes.index')
            ->with('success', "Berhasil memasukkan {$count} siswa ke kelas.");
    }

    public function updateStudentNis(Request $request, SchoolClass $class, User $student): RedirectResponse
    {
        abort_unless($student->role === 'student' && $student->class_id === $class->id, 404);

        $validated = $request->validate([
            'nis' => [
                'required',
                'regex:/^\d{8,20}$/',
                Rule::unique('users', 'nis')->ignore($student),
            ],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.regex' => 'NIS minimal 8 karakter dan hanya boleh berupa angka.',
            'nis.unique' => 'NIS sudah digunakan oleh siswa lain.',
        ]);

        $student->update(['nis' => $validated['nis']]);

        return back()->with('success', 'NIS siswa berhasil diperbarui.');
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(StoreClassRequest $request)
    {
        SchoolClass::create($request->validated());

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas ditambahkan.');
    }

    public function show(SchoolClass $class)
    {
        return redirect()->route('admin.classes.index');
    }

    public function edit(SchoolClass $class)
    {
        return view('admin.classes.edit', compact('class'));
    }

    public function update(UpdateClassRequest $request, SchoolClass $class)
    {
        $class->update($request->validated());

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas diperbarui.');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();

        return back()->with('success', 'Kelas dihapus.');
    }
}
