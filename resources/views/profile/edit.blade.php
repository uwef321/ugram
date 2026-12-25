<x-layout title="Edit profile">
    <div class="w-full max-w-xl px-5 pt-8 sm:px-8">
        <h1 class="text-3xl font-bold">Edit profile</h1>
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf
            @method('PUT')
            <x-form.photo name="avatar" label="Choose a photo" :user="$user" />
            <x-form.field name="name" label="Name" :value="$user->name" autocomplete="name" maxlength="60" required />
            <x-form.field name="username" label="Username" :value="$user->username" hint="Letters, numbers, dots and underscores. Changing it changes your profile link." autocomplete="off" autocapitalize="none" spellcheck="false" maxlength="30" required />
            <x-form.field name="bio" label="Bio" type="textarea" :value="$user->bio" hint="Up to 160 characters." maxlength="160" rows="3" />
            <div class="flex flex-wrap gap-3 pt-2">
                <x-button>Save profile</x-button>
                <x-button :href="route('users.show', $user)" variant="ghost">Cancel</x-button>
            </div>
        </form>
    </div>
</x-layout>
