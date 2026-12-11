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

class MaterialDetailAndStudentModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_all_google_forms_in_material_detail(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $schoolClass = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $subject = Subject::create([
            'class_id' => $schoolClass->id,
            'name' => 'Aljabar',
            'slug' => 'aljabar',
        ]);
        Quiz::create([
            'subject_id' => $subject->id,
            'title' => 'Latihan Persamaan',
            'link' => 'https://docs.google.com/forms/d/e/form-id/viewform',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        Quiz::create([
            'subject_id' => $subject->id,
            'title' => 'Ulangan Harian',
            'link' => 'https://forms.gle/short-form-id',
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.subjects.show', $subject))
            ->assertOk()
            ->assertSee('Latihan Persamaan')
            ->assertSee('Ulangan Harian')
            ->assertSee('src="https://docs.google.com/forms/d/e/form-id/viewform?embedded=true"', false)
            ->assertSee('src="https://forms.gle/short-form-id"', false)
            ->assertSee('Tidak aktif');

        $this->actingAs($admin)
            ->get(route('admin.subjects.index'))
            ->assertOk()
            ->assertSee(route('admin.subjects.show', $subject), false);
    }

    public function test_non_google_quiz_link_is_not_embedded_in_material_detail(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $schoolClass = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $subject = Subject::create([
            'class_id' => $schoolClass->id,
            'name' => 'Aljabar',
            'slug' => 'aljabar',
        ]);
        Quiz::create([
            'subject_id' => $subject->id,
            'title' => 'Tautan Eksternal',
            'link' => 'https://example.com/quiz',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.subjects.show', $subject))
            ->assertOk()
            ->assertSee('Tautan ini bukan tautan Google Forms')
            ->assertDontSee('<iframe', false)
            ->assertSee('https://example.com/quiz');
    }

    public function test_student_sees_account_data_before_opening_a_material_slide(): void
    {
        $student = User::factory()->create([
            'name' => 'Siswa Contoh',
            'email' => 'siswa@example.test',
            'role' => 'student',
        ]);
        $studentClass = SchoolClass::create([
            'name' => 'Kelas XI',
            'slug' => 'kelas-xi',
        ]);
        $student->update(['class_id' => $studentClass->id]);
        $schoolClass = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $subject = Subject::create([
            'class_id' => $schoolClass->id,
            'name' => 'Aljabar',
            'slug' => 'aljabar',
        ]);
        $subtopic = Subtopic::create([
            'subject_id' => $subject->id,
            'name' => 'Persamaan Linear',
            'slug' => 'persamaan-linear',
        ]);
        Slide::create([
            'subtopic_id' => $subtopic->id,
            'title' => 'Pengenalan Persamaan Linear',
            'type' => 'pengertian',
            'content' => 'Materi pengantar.',
            'status' => 'published',
            'sort_order' => 1,
        ]);
        $materialUrl = route('slides.show', ['slug' => $subtopic->slug, 'hal' => 1]);

        $this->actingAs($student)
            ->get(route('subtopics.show', $subtopic->slug))
            ->assertOk()
            ->assertSee('id="student-data-modal"', false)
            ->assertSee('Siswa Contoh')
            ->assertSee('siswa@example.test')
            ->assertSee('id="student-data-class">Kelas XI</dd>', false)
            ->assertSee('data-material-url="'.$materialUrl.'"', false)
            ->assertSee('Pengenalan Persamaan Linear');
    }

    public function test_student_cannot_view_admin_material_detail(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $schoolClass = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $subject = Subject::create([
            'class_id' => $schoolClass->id,
            'name' => 'Aljabar',
            'slug' => 'aljabar',
        ]);

        $this->actingAs($student)
            ->get(route('admin.subjects.show', $subject))
            ->assertForbidden();
    }
}
