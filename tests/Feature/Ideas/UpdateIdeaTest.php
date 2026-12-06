<?php

use App\Models\Idea;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\put;

describe('Update Idea', function () {
    test('happy path: updates an idea successfully', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        actingAs($user)
            ->put('/ideas/'.$idea->id, [
                'title' => 'Updated Title',
                'description' => 'Updated Description',
            ])
            ->assertStatus(302) // Redirects to the home page after successful update.
            ->assertLocation('/home'); // Asserts that the user is redirected to the home page.

        // Refresh the idea instance to get the latest data from the database.
        $idea->refresh();
        expect($idea->title)->toBe('Updated Title');
        expect($idea->description)->toBe('Updated Description');
    });

    test('error path: fails to update an idea with invalid data', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        actingAs($user)
            ->put('/ideas/'.$idea->id, [
                'title' => '', // Invalid title
                'description' => '', // Invalid description
            ])
            ->assertStatus(302) // Redirects back to the edit page on validation error.
            ->assertSessionHasErrors(['title', 'description']);
    });

    test('error path: fails to update if user is not the owner of the idea', function () {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        actingAs($otherUser)
            ->put('/ideas/'.$idea->id, [
                'title' => 'Some Title',
                'description' => 'Some Description',
            ])
            ->assertStatus(404); // Asserts that the server responds with a 404 Not Found status to unauthorized access.
    });

    test('error path: fails to update if idea does not exists', function () {
        $user = User::factory()->create();
        $nonExistentIdeaId = 9999; // Assuming this ID does not exist in the database.

        actingAs($user)
            ->put('/ideas/'.$nonExistentIdeaId, [
                'title' => 'Some Title',
                'description' => 'Some Description',
            ])
            ->assertStatus(404); // Asserts that the server responds with a 404 Not Found status.
    });

    test('error path: fails to update if user is not authenticated', function () {
        $idea = Idea::factory()->create();

        put('/ideas/'.$idea->id, [
            'title' => 'Some Title',
            'description' => 'Some Description',
        ])
            ->assertStatus(302) // Redirects to the login page.
            ->assertLocation('/login'); // Asserts that the user is redirected to the login page.
    });
});
