<?php

namespace App\Actions\Profile;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateProfile
{
    public function __invoke(User $user, array $details, ?UploadedFile $avatar): void
    {
        $previousPath = $user->avatar_path;

        $user->fill($details);

        if ($avatar) {
            $user->avatar_path = $avatar->store('avatars', 'public');
        }

        $user->save();

        if ($avatar && $previousPath) {
            Storage::disk('public')->delete($previousPath);
        }
    }
}
