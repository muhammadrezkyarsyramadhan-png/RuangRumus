<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Slide;
use App\Models\Subject;
use App\Models\Subtopic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LearningController extends Controller
{
    public function home()
    {
        $classes = SchoolClass::orderBy('sort_order')->get();

        return view('learning.home', compact('classes'));
    }

    public function subjects(string $slug)
    {
        $schoolClass = SchoolClass::where('slug', $slug)->firstOrFail();
        $subjects = $schoolClass->subjects;

        return view('learning.subjects', compact('schoolClass', 'subjects'));
    }

    public function subtopics(string $slug)
    {
        $subject = Subject::where('slug', $slug)->with('schoolClass')->firstOrFail();
        $subtopics = $subject->subtopics;

        return view('learning.subtopics', compact('subject', 'subtopics'));
    }

    public function topics(string $slug)
    {
        $subtopic = Subtopic::where('slug', $slug)
            ->with(['subject.schoolClass'])
            ->firstOrFail();
        $slides = $subtopic->slides()->where('status', 'published')->get();

        return view('learning.topics', compact('subtopic', 'slides'));
    }

    public function slide(Request $request, string $slug)
    {
        $subtopic = Subtopic::where('slug', $slug)
            ->with(['subject.schoolClass'])
            ->firstOrFail();
        $slides = $subtopic->slides()->where('status', 'published')->get();
        $total = $slides->count();
        $hal = max(1, min($total > 0 ? $total : 1, (int) $request->query('hal', 1)));
        $slide = $slides[$hal - 1] ?? abort(404);

        $prevUrl = $hal > 1 ? route('slides.show', [$subtopic->slug, 'hal' => $hal - 1]) : null;
        $nextUrl = $hal < $total ? route('slides.show', [$subtopic->slug, 'hal' => $hal + 1]) : null;
        $doneUrl = route('subtopics.show', $subtopic->slug);

        $nextSubtopic = Subtopic::where('subject_id', $subtopic->subject_id)
            ->where('sort_order', '>', $subtopic->sort_order)
            ->orderBy('sort_order')
            ->first();
        $nextSubtopicUrl = $nextSubtopic ? route('slides.show', [$nextSubtopic->slug, 'hal' => 1]) : null;
        $formulaImageUrl = $slide->imageUrl('formula');
        $illustrationImageUrl = $slide->imageUrl('illustration');

        return view('learning.slide', compact(
            'subtopic',
            'slide',
            'slides',
            'hal',
            'total',
            'prevUrl',
            'nextUrl',
            'doneUrl',
            'nextSubtopic',
            'nextSubtopicUrl',
            'formulaImageUrl',
            'illustrationImageUrl'
        ));
    }

    public function slideImage(Request $request, Slide $slide, string $kind): StreamedResponse
    {
        abort_if($slide->status !== 'published' && $request->user()?->role !== 'admin', 404);

        $imagePath = match ($kind) {
            'formula' => $slide->formula_image_url,
            'illustration' => $slide->illustration_image_url,
            default => null,
        };

        abort_unless($imagePath && Storage::disk('public')->exists($imagePath), 404);

        return Storage::disk('public')->response(
            $imagePath,
            null,
            ['Cache-Control' => 'public, max-age=3600', 'X-Content-Type-Options' => 'nosniff'],
            'inline',
        );
    }
}
