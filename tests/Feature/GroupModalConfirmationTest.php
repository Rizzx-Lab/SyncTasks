<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Task;
use App\Models\TaskMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupModalConfirmationTest extends TestCase
{
    use RefreshDatabase;

    private function createGroupWithChairmanAndMember(): array
    {
        $ketua = User::factory()->create();
        $anggota = User::factory()->create();

        $group = Group::create([
            'nama_kelompok' => 'Test Group',
            'mata_pelajaran' => 'Matematika',
            'ketua_id' => $ketua->id,
            'kode_unik' => strtoupper(bin2hex(random_bytes(3))),
        ]);

        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $ketua->id,
            'role' => 'ketua',
        ]);

        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $anggota->id,
            'role' => 'anggota',
        ]);

        return [$ketua, $anggota, $group];
    }

    private function createIncompleteTask(Group $group, User $user): Task
    {
        $task = Task::create([
            'group_id' => $group->id,
            'judul' => 'Incomplete Task',
            'deadline' => now()->addDays(7)->format('Y-m-d'),
            'status' => 'proses',
        ]);

        TaskMember::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'status' => 'proses',
        ]);

        return $task;
    }

    private function createCompleteTask(Group $group, User $user): Task
    {
        $task = Task::create([
            'group_id' => $group->id,
            'judul' => 'Complete Task',
            'deadline' => now()->addDays(7)->format('Y-m-d'),
            'status' => 'selesai',
        ]);

        TaskMember::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'status' => 'selesai',
        ]);

        return $task;
    }

    public function test_group_show_page_contains_archive_modal_markup(): void
    {
        [$ketua, , $group] = $this->createGroupWithChairmanAndMember();

        $response = $this->actingAs($ketua)->get("/groups/{$group->id}");

        $response->assertOk();
        $response->assertSee('Arsipkan Kelompok?', false);
        $response->assertSee('x-show="confirmOpen && confirmType === \'archive\'"', false);
        $response->assertSee('@click="openArchiveModal()"', false);
    }

    public function test_group_show_page_contains_delete_group_modal_markup(): void
    {
        [$ketua, , $group] = $this->createGroupWithChairmanAndMember();

        $response = $this->actingAs($ketua)->get("/groups/{$group->id}");

        $response->assertOk();
        $response->assertSee('Hapus Kelompok Secara Permanen?', false);
        $response->assertSee('x-show="confirmOpen && confirmType === \'deleteGroup\'"', false);
        $response->assertSee('@click="openDeleteGroupModal()"', false);
    }

    public function test_incomplete_tasks_shown_in_modal_when_they_exist(): void
    {
        [$ketua, $anggota, $group] = $this->createGroupWithChairmanAndMember();
        $this->createIncompleteTask($group, $anggota);

        $response = $this->actingAs($ketua)->get("/groups/{$group->id}");

        $response->assertOk();
        $response->assertSee('Ada tugas yang belum selesai:', false);
        $response->assertSee('Incomplete Task', false);
    }

    public function test_no_incomplete_tasks_message_shown_when_all_complete(): void
    {
        [$ketua, $anggota, $group] = $this->createGroupWithChairmanAndMember();
        $this->createCompleteTask($group, $anggota);

        $response = $this->actingAs($ketua)->get("/groups/{$group->id}");

        $response->assertOk();
        $response->assertSee('Semua tugas sudah selesai', false);
        $response->assertDontSee('Ada tugas yang belum selesai', false);
    }

    public function test_archive_action_still_works_after_modal_change(): void
    {
        [$ketua, , $group] = $this->createGroupWithChairmanAndMember();

        $response = $this->actingAs($ketua)->post("/groups/{$group->id}/archive");

        $response->assertRedirect('/dashboard');
        $group->refresh();
        $this->assertTrue($group->is_archived);
        $this->assertNotNull($group->archived_at);
    }

    public function test_delete_group_action_still_works_after_modal_change(): void
    {
        [$ketua, , $group] = $this->createGroupWithChairmanAndMember();

        $response = $this->actingAs($ketua)->delete("/groups/{$group->id}");

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseMissing('groups', ['id' => $group->id]);
    }

    public function test_anggota_cannot_see_archive_and_delete_buttons(): void
    {
        [, $anggota, $group] = $this->createGroupWithChairmanAndMember();

        $response = $this->actingAs($anggota)->get("/groups/{$group->id}");

        $response->assertOk();
        // Check that the modal triggers are not present for anggota
        $response->assertDontSee('@click="openArchiveModal()"', false);
        $response->assertDontSee('@click="openDeleteGroupModal()"', false);
    }
}
