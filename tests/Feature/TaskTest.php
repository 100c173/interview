<?php

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;


class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_task(): void
    {
        //1- Arrange
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        //2- Act
        $response = $this->postJson('/api/tasks', [
            'title' => "My first task",
            'user_id' => $user->id,
            'status' => 'done',
        ]);

        //3- Assert
        $response->assertCreated()->assertJsonPath('title', 'My first task');   //201

        $this->assertDatabaseHas('tasks', [
            'title' => 'My first task',
        ]);
    }

    public function test_guest_cannot_create_task(): void
    {

        $response = $this->postJson('/api/tasks', [
            'title' => 'create task without authenticate',
        ]);

        $response->assertUnauthorized();

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_title_is_required(): void
    {

        //1- Arrange
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        //2- Act
        $response = $this->postJson('/api/tasks', ['status' => 'done', 'user_id' => $user->id,]);
        // $response->dump();

        //3- Assert
        $response->assertUnprocessable()->assertJsonValidationErrors(['title']); //422
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_status_must_be_valid(): void
    {
        //1- Arrange
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        //2- Act
        $response = $this->postJson('/api/tasks', [
            'title' => 'task completed',
            'user_id' => $user->id,
            'status' => 'invalid-status'
        ]);

        //3- Assert
        $response->assertUnprocessable()->assertJsonValidationErrorFor('status')->assertJsonMissingValidationErrors(['title']);
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_owner_can_update_own_task(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Sanctum::actingAs($user1);
        Sanctum::actingAs($user2);

        $task = Task::factory()->for($user1)->create(['title' => 'Original task']);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'update task',
            'status' => 'done',
        ]);

        $response->assertForbidden(); //403

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original task',
            'status' => 'done',
        ]); //200
    }

    public function test_guest_cannot_list_tasks(): void
    {
        $response = $this->getJson('/api/tasks');
        $response->assertUnauthorized();

    }

    public function test_user_sees_only_own_tasks():void{
        
        //Arrange
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        Sanctum::actingAs($user1);
        Sanctum::actingAs($user2);


        $task1 = Task::factory()->for($user1)->create(['title'=>'task1 for user 1']);

        //Act
        $response = $this->getJson("/api/tasks/{$task1->id}");

        //Assert
        $response->assertForbidden(); //403


    }



}