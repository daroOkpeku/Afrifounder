<?php

namespace Tests\Feature;

use Laravel\Passport\Passport;
use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;


class TaskTest extends TestCase
{
    use RefreshDatabase;

    /** @test */

    public function a_user_can_create_a_task()
    {

        $user = User::factory()->create();
        Passport::actingAs($user);


        $data = [
            'title' => 'My Test Task',
            'description' => 'This is a test task description',

        ];

        $response = $this->postJson('/api/createtask', $data);

        $response->assertStatus(200)
            ->assertJson([
                'success' => 'Your Task was successfully created',
            ]);
        $this->assertDatabaseHas('tasks', [
            'title' => 'My Test Task',
            'description' => 'This is a test task description',
            'status' => 'pending',
            'user_id' => $user->id,
        ]);
    }


    public function task_creation_requires_title_and_description()
    {
        $user = User::factory()->create();
        Passport::actingAs($user);


        $response = $this->postJson('/api/createtask', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['title', 'description']);
    }
}
