<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Slide;
use App\Models\Subject;
use App\Models\Subtopic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SlideImageUploadTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Subtopic $subtopic;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = User::factory()->create(['role' => 'admin']);

        $schoolClass = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $subject = Subject::create([
            'class_id' => $schoolClass->id,
            'name' => 'Aljabar',
            'slug' => 'aljabar',
        ]);
        $this->subtopic = Subtopic::create([
            'subject_id' => $subject->id,
            'name' => 'Fungsi Kuadrat',
            'slug' => 'fungsi-kuadrat',
        ]);
    }

    public function test_admin_can_upload_and_remove_slide_images_and_students_see_them(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.subtopics.index'))
            ->assertOk()
            ->assertSee('id="overlay-slide"', false)
            ->assertSee('Gambar Rumus (Opsional)')
            ->assertSee('Gambar Ilustrasi (Opsional)')
            ->assertSee('accept="image/png,image/jpeg,image/webp"', false);

        $this->actingAs($this->admin)
            ->post(route('admin.slides.store'), $this->slideData([
                'formula_image' => UploadedFile::fake()->image('formula.png'),
                'formula_image_caption' => 'Bentuk umum fungsi kuadrat',
                'illustration_image' => UploadedFile::fake()->image('grafik.webp'),
                'illustration_image_caption' => 'Grafik parabola',
            ]))
            ->assertRedirect(route('admin.subtopics.index'));

        $slide = Slide::query()->firstOrFail();
        $formulaImagePath = $slide->formula_image_url;
        Storage::disk('public')->assertExists($slide->formula_image_url);
        Storage::disk('public')->assertExists($slide->illustration_image_url);
        $this->assertStringStartsWith('slides/formulas/', $slide->formula_image_url);
        $this->assertNotSame('formula.png', basename($slide->formula_image_url));

        $this->get(route('slides.show', ['slug' => $this->subtopic->slug, 'hal' => 1]))
            ->assertOk()
            ->assertSee(route('slides.image', [$slide, 'formula']).'?v='.substr(sha1($slide->formula_image_url), 0, 12))
            ->assertSee(route('slides.image', [$slide, 'illustration']).'?v='.substr(sha1($slide->illustration_image_url), 0, 12))
            ->assertSee('Bentuk umum fungsi kuadrat')
            ->assertSee('Grafik parabola');

        $this->get(route('slides.image', [$slide, 'formula']))
            ->assertOk()
            ->assertHeader('content-type', 'image/png');

        $this->actingAs($this->admin)
            ->get(route('admin.subtopics.index'))
            ->assertOk()
            ->assertSee(route('slides.image', [$slide, 'formula']), false)
            ->assertSee('Hapus Gambar');

        $this->actingAs($this->admin)
            ->post(route('admin.slides.update', $slide), $this->slideData([
                '_method' => 'PUT',
                'remove_formula_image' => '1',
                'remove_illustration_image' => '0',
                'formula_image_caption' => 'Bentuk umum fungsi kuadrat',
                'illustration_image_caption' => 'Grafik parabola',
            ]))
            ->assertRedirect(route('admin.subtopics.index'));

        $slide->refresh();
        $this->assertNull($slide->formula_image_url);
        $this->assertNull($slide->formula_image_caption);
        $this->assertNotNull($slide->illustration_image_url);
        Storage::disk('public')->assertMissing($formulaImagePath);
        Storage::disk('public')->assertExists($slide->illustration_image_url);
    }

    public function test_replacing_a_slide_image_from_subtopics_updates_the_student_image(): void
    {
        $originalPath = UploadedFile::fake()->image('original.png')->store('slides/formulas', 'public');
        $slide = Slide::create([
            'subtopic_id' => $this->subtopic->id,
            'title' => 'Definisi Fungsi Kuadrat',
            'type' => 'pengertian',
            'content' => 'Fungsi kuadrat memiliki grafik berbentuk parabola.',
            'formula_image_url' => $originalPath,
            'formula_image_caption' => 'Gambar lama',
            'status' => 'published',
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.subtopics.index'))
            ->assertOk()
            ->assertSee('class="btn btn-sm btn-buka-edit-slide"', false)
            ->assertSee(route('admin.slides.update', $slide), false)
            ->assertSee(route('admin.slides.destroy', $slide), false)
            ->assertSee('title="Hapus slide ini"', false);

        $this->actingAs($this->admin)
            ->post(route('admin.slides.update', $slide), $this->slideData([
                '_method' => 'PUT',
                'redirect_to' => route('admin.subtopics.index'),
                'formula_image' => UploadedFile::fake()->image('replacement.png'),
                'formula_image_caption' => 'Gambar baru',
                'remove_formula_image' => '0',
            ]))
            ->assertRedirect(route('admin.subtopics.index'));

        $slide->refresh();
        $this->assertNotSame($originalPath, $slide->formula_image_url);
        Storage::disk('public')->assertMissing($originalPath);
        Storage::disk('public')->assertExists($slide->formula_image_url);

        $this->get(route('slides.show', ['slug' => $this->subtopic->slug, 'hal' => 1]))
            ->assertOk()
            ->assertSee(route('slides.image', [$slide, 'formula']).'?v='.substr(sha1($slide->formula_image_url), 0, 12))
            ->assertSee('Gambar baru')
            ->assertDontSee(substr(sha1($originalPath), 0, 12));
    }

    public function test_admin_can_delete_a_slide_from_the_subtopic_slide_list(): void
    {
        $slide = Slide::create([
            'subtopic_id' => $this->subtopic->id,
            'title' => 'Slide untuk Dihapus',
            'type' => 'pengertian',
            'content' => 'Isi materi.',
            'status' => 'published',
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->from(route('admin.subtopics.index'))
            ->delete(route('admin.slides.destroy', $slide))
            ->assertRedirect(route('admin.subtopics.index'));

        $this->assertDatabaseMissing('slides', ['id' => $slide->id]);
    }

    public function test_student_page_has_no_image_area_when_no_images_are_uploaded(): void
    {
        $slide = Slide::create([
            'subtopic_id' => $this->subtopic->id,
            'title' => 'Definisi Fungsi Kuadrat',
            'type' => 'pengertian',
            'content' => 'Fungsi kuadrat memiliki grafik berbentuk parabola.',
            'status' => 'published',
            'sort_order' => 1,
        ]);

        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('slides.show', ['slug' => $this->subtopic->slug, 'hal' => 1]))
            ->assertOk()
            ->assertDontSee('<figure class="rr-material-figure">', false);
    }

    public function test_student_cannot_access_images_from_draft_slides(): void
    {
        $imagePath = UploadedFile::fake()->image('draft.png')->store('slides/formulas', 'public');
        $slide = Slide::create([
            'subtopic_id' => $this->subtopic->id,
            'title' => 'Draft',
            'type' => 'pengertian',
            'content' => 'Materi draft.',
            'formula_image_url' => $imagePath,
            'status' => 'draft',
            'sort_order' => 1,
        ]);

        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('slides.image', [$slide, 'formula']))
            ->assertNotFound();

        $this->actingAs($this->admin)
            ->get(route('slides.image', [$slide, 'formula']))
            ->assertOk()
            ->assertHeader('content-type', 'image/png');
    }

    public function test_upload_rejects_unsupported_and_oversized_images_with_clear_messages(): void
    {
        $unsupportedResponse = $this->actingAs($this->admin)
            ->from(route('admin.subtopics.index'))
            ->post(route('admin.slides.store'), $this->slideData([
                'formula_image' => UploadedFile::fake()->create('formula.gif', 100, 'image/gif'),
            ]));

        $unsupportedResponse->assertSessionHasErrors('formula_image');
        $this->assertContains(
            'Format gambar rumus harus PNG, JPG, atau WEBP.',
            session('errors')->get('formula_image'),
        );

        $response = $this->actingAs($this->admin)
            ->from(route('admin.subtopics.index'))
            ->post(route('admin.slides.store'), $this->slideData([
                'formula_image' => UploadedFile::fake()->image('too-large.png')->size(5121),
            ]));

        $response->assertSessionHasErrors('formula_image');
        $this->assertSame(
            'Ukuran gambar rumus maksimal 5 MB.',
            session('errors')->get('formula_image')[0],
        );
    }

    public function test_standalone_slide_listing_and_editor_are_not_available(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/slides')
            ->assertMethodNotAllowed();

        $this->get('/admin/slides/1/edit')->assertNotFound();
    }

    private function slideData(array $overrides = []): array
    {
        return array_merge([
            'subtopic_id' => $this->subtopic->id,
            'title' => 'Definisi Fungsi Kuadrat',
            'type' => 'pengertian',
            'content' => 'Fungsi kuadrat memiliki grafik berbentuk parabola.',
            'steps_text' => 'Kenali koefisien a',
            'note' => 'Jika a positif, parabola membuka ke atas.',
            'status' => 'published',
            'sort_order' => 1,
        ], $overrides);
    }
}
