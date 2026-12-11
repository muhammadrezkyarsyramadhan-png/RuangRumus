<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use ZipArchive;

class StudentImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_assign_existing_students_to_classes_from_csv(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $classX = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $classXI = SchoolClass::create([
            'name' => 'Kelas XI',
            'slug' => 'kelas-xi',
        ]);
        $studentOne = User::factory()->create([
            'name' => 'Ani Terdaftar',
            'email' => 'ani@example.test',
            'role' => 'student',
            'class_id' => $classXI->id,
        ]);
        $studentTwo = User::factory()->create([
            'name' => 'Budi Terdaftar',
            'email' => 'budi@example.test',
            'role' => 'student',
        ]);
        $file = UploadedFile::fake()->createWithContent(
            'siswa.csv',
            "\xEF\xBB\xBFNama,Email,Kelas\nAni Di File,ANI@example.test,Kelas X\nBudi Di File,budi@example.test,Kelas XI\n",
        );

        $this->actingAs($admin)
            ->get(route('admin.classes.index'))
            ->assertOk()
            ->assertSee('Import Siswa ke Kelas')
            ->assertSee('Nama, Email, Kelas')
            ->assertSee('0 Siswa');

        $this->actingAs($admin)
            ->post(route('admin.classes.import'), ['file' => $file])
            ->assertRedirect(route('admin.classes.index'))
            ->assertSessionHas('success', 'Berhasil memasukkan 2 siswa ke kelas.');

        $this->assertDatabaseHas('users', [
            'id' => $studentOne->id,
            'name' => 'Ani Terdaftar',
            'class_id' => $classX->id,
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $studentTwo->id,
            'name' => 'Budi Terdaftar',
            'class_id' => $classXI->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.classes.index'))
            ->assertSee('1 Siswa');
    }

    public function test_import_accepts_template_with_extra_index_column(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $class = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $student = User::factory()->create([
            'email' => 'budi.santoso@example.com',
            'class_id' => null,
        ]);
        $file = UploadedFile::fake()->createWithContent(
            'template.csv',
            "index,Nama,Email,Kelas\n0,Budi Santoso,budi.santoso@example.com,Kelas X\n",
        );

        $this->actingAs($admin)
            ->post(route('admin.classes.import'), ['file' => $file])
            ->assertRedirect(route('admin.classes.index'))
            ->assertSessionHas('success', 'Berhasil memasukkan 1 siswa ke kelas.');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'class_id' => $class->id,
        ]);
    }

    public function test_import_assigns_nis_from_template(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $class = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $student = User::factory()->create([
            'email' => 'budi.santoso@example.com',
            'class_id' => null,
            'nis' => null,
        ]);
        $file = UploadedFile::fake()->createWithContent(
            'template.csv',
            "index,Nama,Email,Kelas,NIS\n0,Budi Santoso,budi.santoso@example.com,Kelas X,12345678\n",
        );

        $this->actingAs($admin)
            ->post(route('admin.classes.import'), ['file' => $file])
            ->assertRedirect(route('admin.classes.index'))
            ->assertSessionHas('success', 'Berhasil memasukkan 1 siswa ke kelas.');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'class_id' => $class->id,
            'nis' => '12345678',
        ]);
    }

    public function test_import_rejects_unknown_student_without_partially_assigning_valid_rows(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $class = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $student = User::factory()->create([
            'email' => 'known@example.test',
            'class_id' => null,
        ]);
        $file = UploadedFile::fake()->createWithContent(
            'siswa.csv',
            "Nama,Email,Kelas\nSiswa Valid,known@example.test,Kelas X\nTidak Terdaftar,missing@example.test,Kelas X\n",
        );

        $this->actingAs($admin)
            ->from(route('admin.classes.index'))
            ->post(route('admin.classes.import'), ['file' => $file])
            ->assertRedirect(route('admin.classes.index'))
            ->assertSessionHasErrors('file');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'class_id' => null,
        ]);
    }

    public function test_import_rejects_class_names_that_do_not_match_an_existing_class(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'email' => 'student@example.test',
            'class_id' => null,
        ]);
        $file = UploadedFile::fake()->createWithContent(
            'siswa.csv',
            "Nama,Email,Kelas\nSiswa,student@example.test,Kelas X\n",
        );

        $this->actingAs($admin)
            ->from(route('admin.classes.index'))
            ->post(route('admin.classes.import'), ['file' => $file])
            ->assertRedirect(route('admin.classes.index'))
            ->assertSessionHasErrors('file');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'class_id' => null,
        ]);
    }

    public function test_admin_can_import_student_assignments_from_an_xlsx_file(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $class = SchoolClass::create([
            'name' => 'Kelas XII',
            'slug' => 'kelas-xii',
        ]);
        $student = User::factory()->create([
            'email' => 'student@example.test',
            'class_id' => null,
        ]);
        $temporaryPath = tempnam(sys_get_temp_dir(), 'rr-xlsx-');
        $archive = new ZipArchive;
        $archive->open($temporaryPath, ZipArchive::OVERWRITE);
        $archive->addFromString(
            'xl/workbook.xml',
            '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Siswa" sheetId="1" r:id="rId1"/></sheets></workbook>',
        );
        $archive->addFromString(
            'xl/_rels/workbook.xml.rels',
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="worksheet" Target="worksheets/sheet1.xml"/></Relationships>',
        );
        $archive->addFromString(
            'xl/sharedStrings.xml',
            '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><si><t>Nama</t></si><si><t>Email</t></si><si><t>Kelas</t></si><si><t>Siswa</t></si><si><t>student@example.test</t></si><si><t>Kelas XII</t></si></sst>',
        );
        $archive->addFromString(
            'xl/worksheets/sheet1.xml',
            '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData><row r="1"><c r="A1" t="s"><v>0</v></c><c r="B1" t="s"><v>1</v></c><c r="C1" t="s"><v>2</v></c></row><row r="2"><c r="A2" t="s"><v>3</v></c><c r="B2" t="s"><v>4</v></c><c r="C2" t="s"><v>5</v></c></row></sheetData></worksheet>',
        );
        $archive->close();
        $file = new UploadedFile(
            $temporaryPath,
            'siswa.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true,
        );

        try {
            $this->actingAs($admin)
                ->post(route('admin.classes.import'), ['file' => $file])
                ->assertRedirect(route('admin.classes.index'))
                ->assertSessionHas('success', 'Berhasil memasukkan 1 siswa ke kelas.');

            $this->assertDatabaseHas('users', [
                'id' => $student->id,
                'class_id' => $class->id,
            ]);
        } finally {
            unlink($temporaryPath);
        }
    }

    public function test_non_student_accounts_cannot_be_assigned_by_import(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $class = SchoolClass::create([
            'name' => 'Kelas X',
            'slug' => 'kelas-x',
        ]);
        $otherAdmin = User::factory()->create([
            'email' => 'admin@example.test',
            'role' => 'admin',
        ]);
        $file = UploadedFile::fake()->createWithContent(
            'siswa.csv',
            "Nama,Email,Kelas\nAdmin,admin@example.test,Kelas X\n",
        );

        $this->actingAs($admin)
            ->from(route('admin.classes.index'))
            ->post(route('admin.classes.import'), ['file' => $file])
            ->assertRedirect(route('admin.classes.index'))
            ->assertSessionHasErrors('file');

        $this->assertDatabaseHas('users', [
            'id' => $otherAdmin->id,
            'class_id' => null,
        ]);
    }

    public function test_student_cannot_import_student_assignments(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)
            ->post(route('admin.classes.import'), [])
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_when_importing_students(): void
    {
        $this->post(route('admin.classes.import'), [])
            ->assertRedirectToRoute('login');
    }
}
