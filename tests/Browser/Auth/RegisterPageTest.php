<?php

use Faker\Factory;

describe('Register Page testing', function () {
    // Create a Faker instance to generate random test data.
    $faker = Factory::create();

    test('happy path: validate register page content', function () {
        $page = visit('/register') // Go to the register page.
            ->assertSee('Register') // The page should have the title 'Register'.
            ->assertSee('Name') // The form should have a field for the name.
            ->assertSee('Email') // The form should have a field for the email.
            ->assertSee('Password') // The form should have a field for the password.
            ->assertSee('Register'); // The form should have a submit button with the text 'Register'.
    });

    test('happy path: register a new user and redirect to the home page', function () use ($faker) {
        visit('/register')
            // Fill out the registration form with valid data.
            ->type('name', $faker->name)
            ->type('email', $faker->unique()->safeEmail)
            ->type('password', 'password')
            ->type('confirmPassword', 'password')
            // Hit the submit button to register the new user.
            ->submit('Register')
            // User should see the home page after successful registration.
            ->assertSee('List of Ideas') // The page should display the list of ideas.
            ->assertTitleContains('List of Ideas')
            ->assertPathIs('/home');
    });

    test('error path: should show validation errors for empty registration form', function () {
        visit('/register')
            // Submit the form without filling any fields.
            ->submit('Register')
            // The page should display validation errors for each required field.
            ->assertSee('The name field is required.')
            ->assertSee('The email field is required.')
            ->assertSee('The password field is required.')
            ->assertSee('The confirm password field is required.')
            ->assertPathIs('/register') // The user should still be on the register page.
            ->assertTitleContains('Register'); // The page should still have the register page title.
    });

    test('error path: invalid email should prevent submit', function () use ($faker) {
        visit('/register')
            // Fill out the registration form with an invalid email.
            ->type('name', $faker->name)
            ->type('email', 'invalid-email')
            ->type('password', 'password')
            ->type('confirmPassword', 'password')
            // Hit the submit button to register the new user. The invalid email should prevent successful submission.
            ->submit('Register')
            ->assertPathIs('/register') // The user should still be on the register page.
            ->assertTitleContains('Register'); // The page should still have the register page title.
    });

    test('error path: password and confirm password must match', function () use ($faker) {
        visit('/register')
            // Fill out the registration form with mismatched passwords.
            ->type('name', $faker->name)
            ->type('email', $faker->unique()->safeEmail)
            ->type('password', 'password')
            ->type('confirmPassword', 'different-password')
            // Hit the submit button to register the new user.
            ->submit('Register')
            // The page should display a validation error for the password confirmation.
            ->assertSee('The confirm password field must match password')
            ->assertPathIs('/register') // The user should still be on the register page.
            ->assertTitleContains('Register'); // The page should still have the register page title.
    });

    test('error path: password must be at least 8 characters', function () use ($faker) {
        visit('/register')
            // Fill out the registration form with a short password.
            ->type('name', $faker->name)
            ->type('email', $faker->unique()->safeEmail)
            ->type('password', 'short')
            ->type('confirmPassword', 'short')
            // Hit the submit button to register the new user.
            ->submit('Register')
            // The page should display a validation error for the password length.
            ->assertSee('The password field must be at least 8 characters.')
            ->assertPathIs('/register') // The user should still be on the register page.
            ->assertTitleContains('Register'); // The page should still have the register page title.
    });
});
