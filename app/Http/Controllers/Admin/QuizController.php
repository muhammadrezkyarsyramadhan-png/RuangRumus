<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function store(Request $request, Subject $subject): RedirectResponse
    {
        $subject->quizzes()->create($this->validatedQuizData($request));

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function update(Request $request, Subject $subject, Quiz $quiz): RedirectResponse
    {
        $this->ensureQuizBelongsToSubject($quiz, $subject);
        $quiz->update($this->validatedQuizData($request));

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Subject $subject, Quiz $quiz): RedirectResponse
    {
        $this->ensureQuizBelongsToSubject($quiz, $subject);
        $quiz->delete();

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Soal dihapus.');
    }

    private function validatedQuizData(Request $request): array
    {
        if ($request->filled('link')) {
            $link = trim($request->input('link'));
            if (! preg_match('~^https?://~i', $link)) {
                $request->merge(['link' => 'https://'.$link]);
            }
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'link' => ['required', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ], [
            'title.required' => 'Judul soal wajib diisi.',
            'link.required' => 'Tautan / link soal wajib diisi.',
            'link.url' => 'Format tautan link soal tidak valid (contoh: https://forms.gle/...).',
            'sort_order.required' => 'Urutan soal wajib diisi.',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function ensureQuizBelongsToSubject(Quiz $quiz, Subject $subject): void
    {
        abort_unless($quiz->subject_id === $subject->id, 404);
    }
}
