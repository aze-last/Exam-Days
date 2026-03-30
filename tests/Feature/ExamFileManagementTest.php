<?php

namespace Tests\Feature;

use App\Models\ExamFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamFileManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_file_management(): void
    {
        $response = $this->get(route('file-management.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_file_management_index(): void
    {
        $user = User::factory()->create();
        $examFile = ExamFile::create([
            'file_name' => 'Sample Reviewer',
            'subject' => 'Science',
            'exam_date' => '2026-04-20',
            'description' => 'Reference material for science review.',
        ]);

        $response = $this->actingAs($user)->get(route('file-management.index'));

        $response->assertOk();
        $response->assertSee($examFile->file_name);
    }

    public function test_authenticated_user_can_create_update_and_delete_an_exam_file(): void
    {
        $user = User::factory()->create();

        $createResponse = $this->actingAs($user)->post(route('file-management.store'), [
            'file_name' => 'Midterm Bundle',
            'subject' => 'History',
            'exam_date' => '2026-04-22',
            'description' => 'Bundle of review sheets for history exams.',
        ]);

        $createResponse->assertRedirect(route('file-management.index'));
        $this->assertDatabaseHas('exam_files', [
            'file_name' => 'Midterm Bundle',
            'subject' => 'History',
        ]);

        $examFile = ExamFile::query()->firstOrFail();

        $updateResponse = $this->put(route('file-management.update', $examFile), [
            'file_name' => 'Final Exam Bundle',
            'subject' => 'History',
            'exam_date' => '2026-05-05',
            'description' => 'Updated file bundle for the final examination.',
        ]);

        $updateResponse->assertRedirect(route('file-management.index'));
        $this->assertDatabaseHas('exam_files', [
            'id' => $examFile->id,
            'file_name' => 'Final Exam Bundle',
        ]);

        $deleteResponse = $this->delete(route('file-management.destroy', $examFile));

        $deleteResponse->assertRedirect(route('file-management.index'));
        $this->assertDatabaseMissing('exam_files', [
            'id' => $examFile->id,
        ]);
    }
}
