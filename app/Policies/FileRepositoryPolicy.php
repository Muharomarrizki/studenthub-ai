<?php

namespace App\Policies;

use App\Models\FileRepository;
use App\Models\User;

class FileRepositoryPolicy
{
    public function view(User $user, FileRepository $fileRepository): bool
    {
        return $user->id == $fileRepository->user_id;
    }

    public function update(User $user, FileRepository $fileRepository): bool
    {
        return $user->id == $fileRepository->user_id;
    }

    public function delete(User $user, FileRepository $fileRepository): bool
    {
        return $user->id == $fileRepository->user_id;
    }
}
