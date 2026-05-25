<?php

namespace App\Services;

use App\Models\User;

class TaskService
{
    public function createTask(
        User $user,
        array $data
    ) {
        return $user
            ->tasks()
            ->create($data);
    }
}