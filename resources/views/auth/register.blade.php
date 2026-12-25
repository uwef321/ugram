<x-form.entrance title="Create an account">
    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5">
        @csrf
        <x-form.field name="name" label="Name" autocomplete="name" maxlength="60" required autofocus />
        <x-form.field name="username" label="Username" hint="Letters, numbers, dots and underscores." autocomplete="off" autocapitalize="none" spellcheck="false" maxlength="30" required />
        <x-form.field name="email" label="Email" type="email" autocomplete="username" required />
        <x-form.field name="password" label="Password" type="password" hint="At least 8 characters." autocomplete="new-password" minlength="8" required />
        <x-button class="min-h-12 w-full">Create account</x-button>
    </form>
    <p class="mt-6 text-sm">
        Already have an account?
        <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center font-bold underline underline-offset-4">Log in</a>
    </p>
</x-form.entrance>
