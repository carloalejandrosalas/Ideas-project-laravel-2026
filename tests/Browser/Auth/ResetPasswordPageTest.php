<?php

use App\Models\PasswordResetToken;
use App\Models\User;

describe('Reset Password Page', function () {
    test('should display the reset password page', function () {
        visit('/reset-password')
            ->assertSee('Reset Password') // Should display the reset password heading.
            ->assertSee('Back') // Should display the back link to login.
            ->assertPathIs('/reset-password') // The user should be remain on the reset password page.
            ->assertTitleContains('Reset Password') // The page should have the reset password page title.
            ->assertSee('Email') // The page should display the email input field.
            ->assertSee('Send Reset Link'); // The page should display the send reset link button.
    });

    test('should send reset password email successfully', function () {
        $user = User::factory()->create();
        visit('/reset-password')
            // Fill out the reset password form with a valid email.
            ->type('email', $user->email)
            // Hit the submit button to send the reset password email.
            ->submit('Send Password Reset Link')
            ->assertPathIs('/login') // The user should be redirected to the login page.
            ->assertSee('We have emailed your password reset link!') // The page should display a success message.
            ->assertTitleContains('Login'); // The page should still have the reset password page title.
    });

    test('should send reset password email when previous reset link has expired', function () {
        $user = User::factory()->create();

        $expiredToken = PasswordResetToken::factory()
            ->forEmail($user->email)
            ->create([
                'expires_at' => now()->subHours(1), // Expired token
            ]);

        visit('/reset-password')
            ->type('email', $user->email)
            ->submit('Send Password Reset Link')
            ->assertPathIs('/login')
            ->assertSee('We have emailed your password reset link!')
            ->assertTitleContains('Login');

        $replacement = PasswordResetToken::where('email', $user->email)->firstOrFail();
        expect($replacement->token)->not->toBe($expiredToken->token);
        expect($replacement->expires_at)->toBeGreaterThan(now()->toDateTimeString());
    });

    test('error path: should show validation error for empty email', function () {
        visit('/reset-password')
            // Submit the form without filling the email field.
            ->submit('Send Password Reset Link')
            // The page should display a validation error for the email field.
            ->assertSee('The email field is required.')
            ->assertPathIs('/reset-password') // The user should still be on the reset password page.
            ->assertTitleContains('Reset Password'); // The page should still have the reset password page title.
    });

    test('error path: non-existent email should not send reset link', function () {
        visit('/reset-password')
            // Fill out the reset password form with a non-existent email.
            ->type('email', 'nonexistent@example.com')
            // Hit the submit button to send the reset password email.
            ->submit('Send Password Reset Link')
            // The page should display a validation error for the email field.
            ->assertSee('The selected email is invalid.')
            ->assertPathIs('/reset-password') // The user should still be on the reset password page.
            ->assertTitleContains('Reset Password'); // The page should still have the reset password page title.
    });

    test('error path: existing reset link still current', function () {
        // Factory an user with a valid password reset token.
        $user = User::factory()->create();

        PasswordResetToken::factory()->create([
            'email' => $user->email,
        ]);

        visit('/reset-password')
            // Fill out the reset password form with an email that has an existing reset link.
            ->type('email', $user->email)
            // Hit the submit button to send the reset password email.
            ->submit('Send Password Reset Link')
            // The page should display a message indicating that the reset link is still current.
            ->assertSee('An existing password reset token is still valid (24 hours alive). Please check your inbox.')
            ->assertPathIs('/login') // The user should be redirected to the login page with the information message.
            ->assertTitleContains('Login'); // The page should have the login page title.
    });
});
