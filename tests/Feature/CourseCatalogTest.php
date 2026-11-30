<?php

namespace Tests\Feature;

use App\Http\Controllers\CourseController;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_catalog_displays_search_and_availability_filters(): void
    {
        $college = CourseController::COLLEGES[0];

        $openCourse = Course::create([
            'course_code' => 'CS 101',
            'title' => 'Introduction to Computing',
            'college' => $college,
            'units' => 3,
            'max_slots' => 40,
            'enrolled_count' => 12,
        ]);

        $fullCourse = Course::create([
            'course_code' => 'CS 301',
            'title' => 'Design and Analysis of Algorithms',
            'college' => $college,
            'units' => 3,
            'max_slots' => 25,
            'enrolled_count' => 25,
        ]);

        // All courses
        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee($openCourse->course_code)
            ->assertSee($fullCourse->course_code);

        // Search filter
        $this->get(route('courses.index', ['search' => 'Algorithms']))
            ->assertOk()
            ->assertSee('CS 301')
            ->assertDontSee('CS 101');

        // Available slots filter
        $this->get(route('courses.index', ['availability' => 'available']))
            ->assertOk()
            ->assertSee('CS 101')
            ->assertDontSee('CS 301');

        // Full slots filter
        $this->get(route('courses.index', ['availability' => 'full']))
            ->assertOk()
            ->assertSee('CS 301')
            ->assertDontSee('CS 101');
    }

    public function test_admin_can_create_edit_and_delete_course_with_prerequisites(): void
    {
        $college = CourseController::COLLEGES[0];

        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $prereq1 = Course::create([
            'course_code' => 'CS 102',
            'title' => 'Computer Programming 1',
            'college' => $college,
            'units' => 3,
            'max_slots' => 35,
            'enrolled_count' => 0,
        ]);

        $prereq2 = Course::create([
            'course_code' => 'MATH 101',
            'title' => 'Discrete Mathematics',
            'college' => $college,
            'units' => 3,
            'max_slots' => 40,
            'enrolled_count' => 0,
        ]);

        // Create course with prerequisites
        $createResponse = $this->actingAs($admin)->post(route('courses.store'), [
            'course_code' => 'cs 201',
            'title' => 'Data Structures and Algorithms',
            'college' => $college,
            'units' => 3,
            'max_slots' => 30,
            'prerequisite_ids' => [(string) $prereq1->id, (string) $prereq2->id],
        ]);

        $createResponse->assertRedirect(route('courses.index'));

        $created = Course::where('course_code', 'CS 201')->firstOrFail();
        $this->assertSame('Data Structures and Algorithms', $created->title);
        $this->assertEqualsCanonicalizing(
            [$prereq1->id, $prereq2->id],
            $created->prerequisites()->pluck('courses.id')->all()
        );

        // Update course & prerequisites
        $updateResponse = $this->actingAs($admin)->put(route('courses.update', $created), [
            'course_code' => 'CS 201',
            'title' => 'Data Structures and Algorithms (Updated)',
            'college' => $college,
            'units' => 4,
            'max_slots' => 35,
            'prerequisite_ids' => [(string) $prereq1->id],
        ]);

        $updateResponse->assertRedirect(route('courses.index'));
        $created->refresh();

        $this->assertSame('Data Structures and Algorithms (Updated)', $created->title);
        $this->assertSame(4, $created->units);
        $this->assertSame(35, $created->max_slots);
        $this->assertSame([$prereq1->id], $created->prerequisites()->pluck('courses.id')->all());

        // Delete course
        $deleteResponse = $this->actingAs($admin)->delete(route('courses.destroy', $created));
        $deleteResponse->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $created->id]);
    }
}
