<?php

use App\Models\Idea;
use App\Models\User;

use function Pest\Laravel\actingAs;

describe('Update Idea Page', function () {
    test('display the edit page with current idea details', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        // Authenticate the user and visit the edit idea page.
        actingAs($user);

        visit('/ideas/'.$idea->id.'/edit')
            // It should load the current idea's title and description into the form fields.
            ->assertValue('title', $idea->title)
            ->assertValue('description', $idea->description)
            ->assertNoJavaScriptErrors();
    });

    test('update the idea successfully', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        actingAs($user);

        $page = visit('/ideas/'.$idea->id.'/edit')
            ->fill('title', 'Updated Title')
            ->fill('description', 'Updated Description')
            ->click('Update');

        $page->assertPathIs('/home')
            ->assertSee('Idea updated successfully')
            ->assertNoJavaScriptErrors();

        $idea->refresh();
        expect($idea->title)->toBe('Updated Title');
        expect($idea->description)->toBe('Updated Description');
    });

    test('display validation errors when updating with empty fields', function () {
        $user = User::factory()->create();
        $idea = Idea::factory()->for($user)->create();

        actingAs($user);

        visit('/ideas/'.$idea->id.'/edit')
            ->fill('title', '')
            ->fill('description', '')
            ->submit('Update') // Submit the form.
            ->assertSee('The title field is required.') // Title required error message.
            ->assertSee('The description field is required.') // Description required error message.
            ->assertPathIs('/ideas/'.$idea->id.'/edit'); // Remains on the edit page after validation errors
    });

});
