<?php

use App\Models\Idea;
use App\Models\User;

use function Pest\Laravel\actingAs;

describe('Delete Idea Page', function () {
    test('delete the idea successfully', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        actingAs($user);

        $page = visit('/ideas/'.$idea->id.'/delete');

        // Validate that the delete confirmation page is displayed correctly
        $page
            ->assertSee('Are you sure you want to delete "'.$idea->title.'"?')
            ->assertSee('Delete')
            ->assertSee('Cancel');

        // Submit the delete form
        $page
            ->submit('Delete')
            ->assertPathIs('/home')
            ->assertSee('Idea "'.$idea->title.'" deleted successfully');

        expect(Idea::find($idea->id))->toBeNull();
    });

    test('cancel deleting the idea', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        actingAs($user);

        // Visit the delete confirmation page.
        $page = visit('/ideas/'.$idea->id.'/delete');

        // Cancel deleting the idea.
        $page
            ->click('Cancel')
            ->assertPathIs('/home')
            ->assertSee($idea->title);

        expect(Idea::find($idea->id))->not->toBeNull();
    });
});
