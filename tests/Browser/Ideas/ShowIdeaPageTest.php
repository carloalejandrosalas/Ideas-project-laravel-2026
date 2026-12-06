<?php

use App\Models\Idea;
use App\Models\User;

use function Pest\Laravel\actingAs;

describe('Show Idea Page', function () {
    test('happy path: should show the idea details', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        actingAs($user);

        $page = visit('/ideas/'.$idea->id);

        $page
            ->assertSee($idea->title)
            ->assertSee($idea->description);
    });

    test('happy path: should redirect to edit page for the idea', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        actingAs($user);

        visit('/ideas/'.$idea->id)
            ->click('Edit')
            ->assertSee('Edit Idea')
            ->assertPathIs('/ideas/'.$idea->id.'/edit');
    });

    test('happy path: should redirect to delete page for the idea', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        actingAs($user);

        visit('/ideas/'.$idea->id)
            ->click('Delete')
            ->assertSee('Delete Idea')
            ->assertPathIs('/ideas/'.$idea->id.'/delete')
            ->assertSee($idea->title);
    });

    test('error path: should show a 404 page for a non-existent idea', function () {
        $user = User::factory()->create();

        actingAs($user);

        $page = visit('/ideas/999999');

        $page->assertSee('404');
    });

    test('error path: should show the 404 page if no access to the idea', function () {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $idea = Idea::factory()->for($otherUser)->create();

        actingAs($user);

        $page = visit('/ideas/'.$idea->id);

        $page->assertSee('404');
    });

    test('error path: should show the 404 page if the idea is deleted', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();
        $idea->delete();

        actingAs($user);

        $page = visit('/ideas/'.$idea->id);

        $page->assertSee('404');
    });
});
