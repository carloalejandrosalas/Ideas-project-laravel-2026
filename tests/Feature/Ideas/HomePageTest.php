<?php

use App\Models\Idea;
use App\Models\User;

use function Pest\Laravel\actingAs;

describe('Home Page', function () {

    it('should see the home page with the list of ideas and the add idea button', function () {
        // Create a user to act as the authenticated user.
        $user = User::factory()->create();
        // Create an idea associated with the authenticated user.
        $idea = Idea::factory()->for($user)->create();

        // Mimic authentication and visit the home page.
        actingAs($user)->get('/home') // Go to home.
            ->assertStatus(200) // The home page should load successfully.
            ->assertSee('List of Ideas') // Title should be visible
            ->assertSee('+ Add Idea') // Add Idea button should be visible
            ->assertSee($idea->title) // The new idea should be visible.
            ->assertSee($idea->description) // And its description should be visible as well.
            ->assertSee(route('ideas.create'), false); // The actual URL to add a new idea should be present.
    });

    it('should see the view page when clicking an existing idea', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        actingAs($user)->get('/home') // Go to home.
            ->assertStatus(200) // The home page should load successfully.
            ->assertSee($idea->title) // The idea's title should be visible.
            ->assertSee($idea->description) // The idea's description should be visible.
            ->assertSee(route('ideas.show', $idea), false); // The actual URL to view the idea should be present.
    });
});
