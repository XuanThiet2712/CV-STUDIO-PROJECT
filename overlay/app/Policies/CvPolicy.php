<?php

namespace App\Policies;

use App\Models\Cv;
use App\Models\User;

class CvPolicy
{
    public function update(User $user, Cv $cv): bool
    {
        return $user->id === (int) $cv->user_id;
    }

    public function delete(User $user, Cv $cv): bool
    {
        return $this->update($user, $cv);
    }
}
