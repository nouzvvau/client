<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MuridPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_shows_all_class_categories_in_order(): void
    {
        $this->get(route('murid.index'))
            ->assertOk()
            ->assertSeeInOrder(Student::CLASSES);
    }

    public function test_students_are_grouped_by_class_and_keep_insertion_order(): void
    {
        Student::create(['name' => 'Zahra Pertama', 'class' => Student::CLASSES[0]]);
        Student::create(['name' => 'Ahmad Kedua', 'class' => Student::CLASSES[0]]);
        Student::create(['name' => 'Bima Kelas B', 'class' => Student::CLASSES[1]]);

        $this->get(route('murid.index'))
            ->assertOk()
            ->assertSeeInOrder([
                Student::CLASSES[0],
                'Zahra Pertama',
                'Ahmad Kedua',
                Student::CLASSES[1],
                'Bima Kelas B',
            ]);
    }

    public function test_only_active_students_are_listed(): void
    {
        Student::create([
            'name' => 'Murid Aktif',
            'class' => Student::CLASSES[0],
            'status' => Student::STATUS_ACTIVE,
        ]);

        Student::create([
            'name' => 'Murid Cuti',
            'class' => Student::CLASSES[0],
            'status' => Student::STATUS_LEAVE,
        ]);

        Student::create([
            'name' => 'Murid Nonaktif',
            'class' => Student::CLASSES[0],
            'status' => Student::STATUS_INACTIVE,
        ]);

        $this->get(route('murid.index'))
            ->assertOk()
            ->assertSee('Murid Aktif')
            ->assertDontSee('Murid Cuti')
            ->assertDontSee('Murid Nonaktif');
    }

    public function test_search_only_returns_matching_students(): void
    {
        Student::create(['name' => 'Ani Lestari', 'class' => Student::CLASSES[0]]);
        Student::create(['name' => 'Budi Santoso', 'class' => Student::CLASSES[0]]);

        $this->get(route('murid.index', ['search' => 'Ani']))
            ->assertOk()
            ->assertSee('Ani Lestari')
            ->assertDontSee('Budi Santoso');
    }

    public function test_students_without_class_are_not_lost(): void
    {
        Student::create(['name' => 'Murid Tanpa Kelas', 'class' => null]);

        $this->get(route('murid.index'))
            ->assertOk()
            ->assertSee('Belum ditentukan')
            ->assertSee('Murid Tanpa Kelas');
    }

    public function test_legacy_madya_class_names_are_not_displayed(): void
    {
        Student::create(['name' => 'Murid Madya', 'class' => 'Karawitan Madya I']);

        $this->get(route('murid.index'))
            ->assertOk()
            ->assertSee('Karawitan Madya I')
            ->assertDontSee('Karawitan Madya Tingkat 1 (Madya 1)')
            ->assertDontSee('Karawitan Madya Tingkat 2 (Madya 2)');
    }

    public function test_total_student_badge_is_not_rendered(): void
    {
        Student::create(['name' => 'Murid Badge', 'class' => Student::CLASSES[0]]);

        $this->get(route('murid.index'))
            ->assertOk()
            ->assertDontSee('Daftar murid aktif');
    }
}
