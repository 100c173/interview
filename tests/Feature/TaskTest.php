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

    public function test_user_cannot_edit_another_user_task(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();


        Sanctum::actingAs($intruder);

        $task = Task::factory()->for($owner)->create(['title' => 'Original task']);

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

    public function test_owner_can_update_own_task(): void
    {
        $me = User::factory()->create();
        $task = Task::factory()->for($me)->create(['title' => 'my task']);


        Sanctum::actingAs($me);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'edit my task',
            'status' => 'done'
        ]);

        $response->assertOk()
                 ->assertJsonPath('title','edit my task')
                 ->assertJsonPath('status','done');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'edit my task',
            'status' => 'done'
        ]);
    }

    public function test_guest_cannot_list_tasks(): void
    {
        $response = $this->getJson('/api/tasks');
        $response->assertUnauthorized();

    }

    public function test_user_cannot_view_another_users_task(): void
    {

        //Arrange
        $owner = User::factory()->create();
        $intruder = User::factory()->create();


        Sanctum::actingAs($intruder);


        $task1 = Task::factory()->for($owner)->create(['title' => 'task1 for user 1']);

        //Act
        $response = $this->getJson("/api/tasks/{$task1->id}");

        //Assert
        $response->assertForbidden(); //403

    }

    public function test_owner_can_view_own_task(): void
    {
        $owner = User::factory()->create();
        $task = Task::factory()->for($owner)->create();

        Sanctum::actingAs($owner);

        $this->getJson("/api/tasks/{$task->id}")
            ->assertOk()
            ->assertJsonPath('id', $task->id);
    }


    public function test_list_returns_only_my_tasks(): void
    {

        $me = User::factory()->create();
        $other = User::factory()->create();

        Task::factory()->for($me)->create(['title' => 'my task', 'status' => 'done']);
        Task::factory()->for($other)->create(['title' => 'other task', 'status' => 'done']);

        Sanctum::actingAs($me);

        $response = $this->getJson('/api/tasks?status=done');
        $response->assertOk()->assertJsonCount(1);

    }

    public function test_owner_can_delete_own_task():void{
        $owner = User::factory()->create();
        Sanctum::actingAs($owner);
        $task = Task::factory()->for($owner)->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertNoContent(); //204

        $this->assertModelMissing($task);
    }

    public function test_user_cannot_delete_another_users_task(){
        $owner =  User::factory()->create();
        $intruder = User::factory()->create();

        $task1 = Task::factory()->for($owner)->create();

        Sanctum::actingAs($intruder);

        $response = $this->deleteJson("/api/tasks/{$task1->id}");

        $response->assertForbidden();

        $this->assertModelExists($task1);


    }



}