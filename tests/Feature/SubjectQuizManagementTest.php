<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\SchoolClass;
use App\Models\Slide;
use App\Models\Subject;
use App\Models\Subtopic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectQuizManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Subject $subject;

    private Slide $slide;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $schoolClass = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $this->subject = Subject::create([
            'class_id' => $schoolClass->id,
            'name' => 'Aljabar',
            'slug' => 'aljabar',
        ]);
        $subtopic = Subtopic::create([
            'subject_id' => $this->subject->id,
            'name' => 'Persamaan Kuadrat',
            'slug' => 'persamaan-kuadrat',
        ]);
        $this->slide = Slide::create([
            'subtopic_id' => $subtopic->id,
            'title' => 'Bentuk Umum',
            'type' => 'pengertian',
            'content' => 'Bentuk umum persamaan kuadrat.',
            'status' => 'published',
            'sort_order' => 1,
        ]);
    }

    public function test_quiz_overlay_is_only_available_from_subject_management(): void
    {
        $quiz = Quiz::create([
            'subject_id' => $this->subject->id,
            'title' => 'Latihan Persamaan Kuadrat',
            'link' => 'https://forms.gle/example',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.subjects.index'))
            ->assertOk()
            ->assertSee('id="overlay-soal"', false)
            ->assertSee(route('admin.subjects.quizzes.store', $this->subject), false)
            ->assertSee(route('admin.subjects.quizzes.update', [$this->subject, $quiz]), false)
            ->assertSee('Latihan Persamaan Kuadrat')
            ->assertDontSee('Kelola Soal')
            ->assertDontSee('name="quiz_url"', false);

        $this->actingAs($this->admin)
            ->get(route('admin.subtopics.index'))
            ->assertOk()
            ->assertSee('id="overlay-slide"', false)
            ->assertDontSee('id="overlay-soal"', false);

        $this->actingAs($this->admin)
            ->get('/admin/quizzes')
            ->assertNotFound();
    }

    public function test_quiz_can_be_added_from_subject_management(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.subjects.quizzes.store', $this->subject), [
                'title' => 'Latihan Baru',
                'link' => 'forms.gle/latihan-baru',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.subjects.index'));

        $this->assertDatabaseHas('quizzes', [
            'subject_id' => $this->subject->id,
            'title' => 'Latihan Baru',
            'link' => 'https://forms.gle/latihan-baru',
            'is_active' => true,
            'sort_order' => 2,
        ]);
    }

    public function test_subject_form_no_longer_accepts_quiz_links(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.subjects.store'), [
                'class_id' => $this->subject->class_id,
                'name' => 'Trigonometri',
                'slug' => 'trigonometri',
                'description' => 'Materi trigonometri.',
                'icon' => '',
                'sort_order' => 2,
                'quiz_url' => 'https://forms.gle/old-entry-point',
            ])
            ->assertRedirect(route('admin.subjects.index'));

        $this->assertDatabaseHas('subjects', [
            'slug' => 'trigonometri',
            'quiz_url' => null,
        ]);
    }

    public function test_quiz_can_be_updated_from_its_subject(): void
    {
        $quiz = Quiz::create([
            'subject_id' => $this->subject->id,
            'title' => 'Latihan Lama',
            'link' => 'https://forms.gle/latihan-lama',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.subjects.quizzes.update', [$this->subject, $quiz]), [
                'title' => 'Latihan Diperbarui',
                'link' => 'forms.gle/latihan-baru',
                'sort_order' => 3,
            ])
            ->assertRedirect(route('admin.subjects.index'));

        $this->assertDatabaseHas('quizzes', [
            'id' => $quiz->id,
            'subject_id' => $this->subject->id,
            'title' => 'Latihan Diperbarui',
            'link' => 'https://forms.gle/latihan-baru',
            'is_active' => false,
            'sort_order' => 3,
        ]);
    }

    public function test_quiz_can_be_deleted_from_its_subject(): void
    {
        $quiz = Quiz::create([
            'subject_id' => $this->subject->id,
            'title' => 'Latihan Hapus',
            'link' => 'https://forms.gle/latihan-hapus',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.subjects.quizzes.destroy', [$this->subject, $quiz]))
            ->assertRedirect(route('admin.subjects.index'));

        $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
    }

    public function test_subject_cannot_edit_a_quiz_owned_by_another_subject(): void
    {
        $otherClass = SchoolClass::create([
            'name' => 'Kelas XI',
            'slug' => 'kelas-xi',
        ]);
        $otherSubject = Subject::create([
            'class_id' => $otherClass->id,
            'name' => 'Geometri',
            'slug' => 'geometri',
        ]);
        $quiz = Quiz::create([
            'subject_id' => $otherSubject->id,
            'title' => 'Soal Geometri',
            'link' => 'https://forms.gle/geometri',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.subjects.quizzes.update', [$this->subject, $quiz]), [
                'title' => 'Soal Diubah',
                'link' => 'https://forms.gle/ubah',
                'sort_order' => 1,
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('quizzes', [
            'id' => $quiz->id,
            'subject_id' => $otherSubject->id,
            'title' => 'Soal Geometri',
        ]);
    }
}
