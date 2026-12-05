<?php

namespace Tests\Common;

use App\Models\User;
use Pest\Browser\Api\PendingAwaitablePage;

function getAuthenticatedPage(User $user, string $targetPage): PendingAwaitablePage
{
    $page = visit('/login');

    $page->fill('email', $user->email);
    $page->fill('password', 'password'); // Assuming the default password for the user factory is 'password'
    $page->click('Login');

    $page->visit($targetPage);

    return $page;
}
