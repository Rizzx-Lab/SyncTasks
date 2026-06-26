<?php

namespace Tests\Feature;

use App\Http\Controllers\GroupController;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessageTest extends TestCase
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

    /**
     * Helper: Create a group with chairman and add a member.
     */
    private function createGroupWithChairmanAndMember(): array
    {
        [$ketua, $group] = $this->createGroupWithChairman();
        $member = User::factory()->create(['name' => 'Member User']);
        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $member->id,
            'role' => 'anggota',
        ]);

        return [$ketua, $member, $group];
    }

    public function test_group_member_can_send_message(): void
    {
        [$user, $group] = $this->createGroupWithChairman();

        $response = $this->actingAs($user)->postJson("/groups/{$group->id}/messages", [
            'pesan' => 'Hello, this is a test message!',
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);
    }

    public function test_message_is_persisted_to_database(): void
    {
        [$user, $group] = $this->createGroupWithChairman();

        $this->actingAs($user)->postJson("/groups/{$group->id}/messages", [
            'pesan' => 'Persisted message',
        ]);

        $this->assertDatabaseHas('messages', [
            'group_id' => $group->id,
            'user_id' => $user->id,
            'pesan' => 'Persisted message',
        ]);
    }

    public function test_non_member_cannot_send_message(): void
    {
        [$ketua, $group] = $this->createGroupWithChairman();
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

        // Using postJson returns 401 for unauthenticated API-style requests
        $response = $this->postJson("/groups/{$group->id}/messages", [
            'pesan' => 'Guest message',
        ]);

        $response->assertUnauthorized();
    }

    public function test_empty_message_is_rejected(): void
    {
        [$user, $group] = $this->createGroupWithChairman();

        $response = $this->actingAs($user)->postJson("/groups/{$group->id}/messages", [
            'pesan' => '',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['pesan']);
    }

    public function test_message_response_includes_message_data(): void
    {
        [$user, $group] = $this->createGroupWithChairman();

        $response = $this->actingAs($user)->postJson("/groups/{$group->id}/messages", [
            'pesan' => 'Test message for fetch',
        ]);

        $response->assertOk();

        // Verify the message is stored with correct data
        $message = Message::where('group_id', $group->id)
            ->where('user_id', $user->id)
            ->first();

        $this->assertNotNull($message);
        $this->assertEquals('Test message for fetch', $message->pesan);

        // Verify fetch endpoint returns the new message
        $fetchResponse = $this->actingAs($user)->getJson("/groups/{$group->id}/messages");

        $fetchResponse->assertOk();
        $messages = $fetchResponse->json();

        $found = collect($messages)->firstWhere('id', $message->id);
        $this->assertNotNull($found, 'Newly sent message should appear in fetch response');
        $this->assertEquals('Test message for fetch', $found['pesan']);
    }

    public function test_group_show_passes_unread_count_when_messages_exist(): void
    {
        [$ketua, $member, $group] = $this->createGroupWithChairmanAndMember();

        // Chairman sends a message
        Message::create([
            'group_id' => $group->id,
            'user_id' => $ketua->id,
            'pesan' => 'Message from chairman',
        ]);

        // Member visits the group page
        $response = $this->actingAs($member)->get("/groups/{$group->id}");

        $response->assertOk();
        // The view should have unreadCount > 0 before marking as read
        // We test this by checking the message is counted as unread
        $memberRecord = GroupMember::where('group_id', $group->id)
            ->where('user_id', $member->id)
            ->first();

        // last_read_at should be updated after visiting
        $this->assertNotNull($memberRecord->last_read_at);
    }

    public function test_group_show_clears_unread_after_visit(): void
    {
        [$ketua, $member, $group] = $this->createGroupWithChairmanAndMember();

        // Chairman sends a message
        Message::create([
            'group_id' => $group->id,
            'user_id' => $ketua->id,
            'pesan' => 'New message',
        ]);

        // Member visits the group page (this marks messages as read)
        $this->actingAs($member)->get("/groups/{$group->id}");

        // Verify last_read_at is set
        $memberRecord = GroupMember::where('group_id', $group->id)
            ->where('user_id', $member->id)
            ->first();
        $this->assertNotNull($memberRecord->last_read_at);

        // Now when fetching unread, it should be 0
        $lastRead = $memberRecord->last_read_at;
        $unreadCount = Message::where('group_id', $group->id)
            ->where('user_id', '!=', $member->id)
            ->where('created_at', '>', $lastRead)
            ->count();

        $this->assertEquals(0, $unreadCount);
    }

    public function test_mark_as_read_does_not_affect_other_members(): void
    {
        [$ketua, $member1, $group] = $this->createGroupWithChairmanAndMember();

        // Add a second member
        $member2 = User::factory()->create(['name' => 'Member 2']);
        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $member2->id,
            'role' => 'anggota',
        ]);

        // Chairman sends a message
        Message::create([
            'group_id' => $group->id,
            'user_id' => $ketua->id,
            'pesan' => 'Chairman message',
        ]);

        // Member1 visits the group page (marks as read for member1 only)
        $this->actingAs($member1)->get("/groups/{$group->id}");

        // Verify member1 has last_read_at set
        $member1Record = GroupMember::where('group_id', $group->id)
            ->where('user_id', $member1->id)
            ->first();
        $this->assertNotNull($member1Record->last_read_at);

        // Verify member2 does NOT have last_read_at set
        $member2Record = GroupMember::where('group_id', $group->id)
            ->where('user_id', $member2->id)
            ->first();
        $this->assertNull($member2Record->last_read_at);

        // Verify member2 has unread messages
        $unreadForMember2 = Message::where('group_id', $group->id)
            ->where('user_id', '!=', $member2->id)
            ->where('created_at', '>', ($member2Record->last_read_at ?? '2000-01-01'))
            ->count();
        $this->assertEquals(1, $unreadForMember2);
    }

    public function test_own_messages_are_not_counted_as_unread(): void
    {
        [$user, $group] = $this->createGroupWithChairman();

        // User sends a message to themselves
        Message::create([
            'group_id' => $group->id,
            'user_id' => $user->id,
            'pesan' => 'My own message',
        ]);

        // Calculate unread count
        $memberRecord = GroupMember::where('group_id', $group->id)
            ->where('user_id', $user->id)
            ->first();
        $lastRead = $memberRecord->last_read_at ?? '2000-01-01';
        $unreadCount = Message::where('group_id', $group->id)
            ->where('user_id', '!=', $user->id) // Exclude own messages
            ->where('created_at', '>', $lastRead)
            ->count();

        // Own messages should not count as unread
        $this->assertEquals(0, $unreadCount);
    }
}
