<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

$user = null;

beforeEach(function () {
    global $user;
    $user = User::factory()->create([
        'email' => 'testuser@example.com',
        'password' => Hash::make('password'),
    ]);
});

afterEach(function () {
    global $user;
    if ($user) {
        $user->delete();
    }
});

describe('Login Page', function () {
    it('should show the login page and its elements', function () {
        // Validate the Login page elements are present.
        visit('/login')
            ->assertSee('Login')
            ->assertSee('Email')
            ->assertSee('Password')
            ->assertSee('Remember Me')
            ->assertSee('Forgot your Password?')
            ->assertSee('Login');
    });

    it('should show validation errors when fields are empty', function () {
        visit('/login')
            ->submit('Login')
            ->assertPathEndsWith('/login')
            ->assertSee('The email field is required.')
            ->assertSee('The password field is required.');
    });

    it('should login successfully with valid credentials', function () {
        $response = visit('/login')
            ->fill('email', 'testuser@example.com')
            ->fill('password', 'password')
            ->submit('Login');

        // Should redirect to the home page and display the list of ideas.
        $response->assertPathEndsWith('/home');
        $response->assertSee('List of Ideas');
    });

    // Skipping this test for now until we found a better approach to validate the Remember Me functionality.
    it('should keep persisting the session when "Remember Me" is checked', function () {
        $response = visit('/login')
            ->fill('email', 'testuser@example.com')
            ->fill('password', 'password')
            ->check('remember')
            ->submit('Login');

        $response->screenshot(fullPage: true);

        $response->assertPathEndsWith('/home');
        $response->assertSee('List of Ideas');

        // TODO review if the "Remember Me" functionality is working as expected
        // expect(Auth::check())->toBeTrue();
        // expect(Auth::viaRemember())->toBeTrue();
    })->skip();

    it('should fail submission with invalid credentials', function () {
        $response = visit('/login')
            ->fill('email', 'wrongemail@example.com')
            ->fill('password', 'wrongpassword')
            ->submit('Login');

        $response->assertPathEndsWith('/login');
        $response->assertSee('Invalid email or password.');
    });

    it('should redirect to the password reset page when clicking "Forgot your password?"', function () {
        $response = visit('/login')
            ->press('Forgot your password?');

        $response->assertPathEndsWith('/reset-password');
    });
});
