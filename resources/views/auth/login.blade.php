<x-form.entrance title="Log in">
    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf
        <x-form.field name="email" label="Email" type="email" autocomplete="username" required autofocus />
        <x-form.field name="password" label="Password" type="password" autocomplete="current-password" required />
        <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm">
            <input type="checkbox" name="remember" value="1" class="size-5 accent-accent" @checked(old('remember'))>
            Keep me logged in
        </label>
        <x-button class="min-h-12 w-full">Log in</x-button>
    </form>
    <p class="mt-6 text-sm">
        New here?
        <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center font-bold underline underline-offset-4">Create an account</a>
    </p>
</x-form.entrance>
