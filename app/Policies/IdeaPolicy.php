<?php

namespace App\Policies;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class IdeaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): Response
    {
        return $user->isAdmin() ? Response::allow() : Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Idea $idea): Response
    {
        // Check if the user is an admin
        if ($user->isAdmin()) {
            return Response::allow();
        }

        // Check if the user is the owner of the idea
        return $this->isOwner($user, $idea);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Idea $idea): Response
    {
        return $this->isOwner($user, $idea);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Idea $idea): Response
    {
        return $this->isOwner($user, $idea);
    }

    protected function isOwner(User $user, Idea $idea): Response
    {
        // Similar to $user->id === $idea->user_id check, but using the is() method for comparison
        return $user->is($idea->user) ? Response::allow() : Response::denyAsNotFound();
    }
}
