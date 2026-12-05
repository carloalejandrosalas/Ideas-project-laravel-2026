<?php

use App\Models\User;

use function Pest\Laravel\actingAs;

describe('New Idea Page', function () {
    it('should see the new idea page with the form to create a new idea', function () {
        $user = User::factory()->create();

        actingAs($user)->get('/ideas/create') // Go to the new idea page.
            ->assertStatus(200) // The new idea page should load successfully.
            ->assertSee('Create Idea') // The page should have the title 'Create Idea'.
            ->assertSee('Title') // The form should have a field for the title.
            ->assertSee('Description') // The form should have a field for the description.
            ->assertSee('Save'); // The form should have a submit with the text "Save" button.
    });

});
