<?php

namespace Tests\Feature;

use App\Enums\RequestStatus;
use App\Models\ClientRequest;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RequestAccessAndHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_cannot_view_another_clients_request(): void
    {
        $owner = User::factory()->create();
        $anotherClient = User::factory()->create();
        $service = Service::create(['name' => 'Consulting', 'is_active' => true]);
        $request = $this->createRequest($owner, $service);

        $this->actingAs($anotherClient)
            ->get(route('client-requests.show', $request))
            ->assertForbidden();
    }

    public function test_internal_history_entry_is_visible_to_managers_but_not_clients(): void
    {
        $client = User::factory()->create();
        $manager = User::factory()->manager()->create();
        $service = Service::create(['name' => 'Consulting', 'is_active' => true]);
        $request = $this->createRequest($client, $service);
        $internalComment = 'Internal follow-up note';

        $this->actingAs($manager)
            ->post(route('manager.comment', $request), [
                'comment' => $internalComment,
                'is_internal' => true,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('request_histories', [
            'client_request_id' => $request->id,
            'user_id' => $manager->id,
            'is_internal' => true,
            'comment' => $internalComment,
        ]);

        $this->actingAs($client)
            ->get(route('client-requests.show', $request))
            ->assertOk()
            ->assertDontSee($internalComment);

        $this->actingAs($manager)
            ->get(route('manager.show', $request))
            ->assertOk()
            ->assertSee($internalComment);
    }

    public function test_status_transition_is_saved_with_its_history_entry(): void
    {
        $client = User::factory()->create();
        $manager = User::factory()->manager()->create();
        $service = Service::create(['name' => 'Consulting', 'is_active' => true]);
        $request = $this->createRequest($client, $service);

        $this->actingAs($manager)
            ->patch(route('manager.status', $request), [
                'status' => RequestStatus::IN_PROGRESS->value,
                'comment' => 'Assigned for processing',
            ])
            ->assertRedirect();

        $this->assertSame(RequestStatus::IN_PROGRESS, $request->fresh()->status);
        $this->assertDatabaseHas('request_histories', [
            'client_request_id' => $request->id,
            'user_id' => $manager->id,
            'from_status' => RequestStatus::NEW->value,
            'to_status' => RequestStatus::IN_PROGRESS->value,
            'is_internal' => false,
            'comment' => 'Assigned for processing',
        ]);
    }

    private function createRequest(User $client, Service $service): ClientRequest
    {
        return ClientRequest::create([
            'service_id' => $service->id,
            'client_id' => $client->id,
            'status' => RequestStatus::NEW,
            'subject' => 'Help request',
            'body' => 'Request details',
            'contact_name' => $client->name,
            'contact_email' => $client->email,
        ]);
    }
}
