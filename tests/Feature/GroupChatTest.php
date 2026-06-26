<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupChatTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper: Create a user, a group with that user as chairman,
     * and return them both.
     */
    private function createGroupWithChairman(): array
    {
        $user = User::factory()->create();
        $group = Group::create([
            'nama_kelompok' => 'Test Group',
            'mata_pelajaran' => 'Matematika',
            'ketua_id' => $user->id,
            'kode_unik' => strtoupper(bin2hex(random_bytes(3))),
        ]);
        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $user->id,
            'role' => 'ketua',
        ]);

        return [$user, $group];
    }

    public function test_member_can_send_message_to_group_chat(): void
    {
        [$user, $group] = $this->createGroupWithChairman();

        $response = $this->actingAs($user)->postJson("/groups/{$group->id}/messages", [
            'pesan' => 'Hello from test!',
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);
    }

    public function test_message_is_stored_exactly_once_in_database(): void
    {
        [$user, $group] = $this->createGroupWithChairman();

        $initialCount = Message::count();

        $this->actingAs($user)->postJson("/groups/{$group->id}/messages", [
            'pesan' => 'Single message',
        ]);

        $this->assertEquals($initialCount + 1, Message::count());

        // Verify the message exists with correct data
        $this->assertDatabaseHas('messages', [
            'group_id' => $group->id,
            'user_id' => $user->id,
            'pesan' => 'Single message',
        ]);
    }

    public function test_non_member_cannot_send_message(): void
    {
        [$author, $group] = $this->createGroupWithChairman();
        $outsider = User::factory()->create();

        $response = $this->actingAs($outsider)->postJson("/groups/{$group->id}/messages", [
            'pesan' => 'Unauthorized message',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('messages', [
            'pesan' => 'Unauthorized message',
        ]);
    }

    public function test_guest_cannot_send_message(): void
    {
        [$_, $group] = $this->createGroupWithChairman();

        $response = $this->postJson("/groups/{$group->id}/messages", [
            'pesan' => 'Guest message',
        ]);

        $response->assertUnauthorized();
    }

    public function test_empty_message_is_rejected(): void
    {
        [$user, $group] = $this->createGroupWithChairman();

        $initialCount = Message::count();

        $response = $this->actingAs($user)->postJson("/groups/{$group->id}/messages", [
            'pesan' => '',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['pesan']);

        // Verify no message was stored
        $this->assertEquals($initialCount, Message::count());
    }
}
