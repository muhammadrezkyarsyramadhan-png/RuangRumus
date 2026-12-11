<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassStudentDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_class_detail_lists_students_name_email_class_and_nis(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $class = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $student = User::factory()->create([
            'name' => 'Siswa Contoh',
            'email' => 'siswa@example.test',
            'role' => 'student',
            'class_id' => $class->id,
            'nis' => '12345678',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.classes.index'))
            ->assertOk()
            ->assertSee('Daftar Siswa')
            ->assertSee('Siswa Contoh')
            ->assertSee('siswa@example.test')
            ->assertSee('12345678')
            ->assertSee('Kelas X');
    }

    public function test_admin_can_update_a_students_nis(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $class = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $student = User::factory()->create([
            'role' => 'student',
            'class_id' => $class->id,
            'nis' => null,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.classes.students.nis.update', [$class, $student]), [
                'nis' => '87654321',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'nis' => '87654321',
        ]);
    }

    public function test_nis_must_contain_at_least_eight_digits(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $class = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $student = User::factory()->create([
            'role' => 'student',
            'class_id' => $class->id,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.classes.index'))
            ->put(route('admin.classes.students.nis.update', [$class, $student]), [
                'nis' => '1234567',
            ])
            ->assertRedirect(route('admin.classes.index'))
            ->assertSessionHasErrors('nis');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'nis' => null,
        ]);
    }
}
