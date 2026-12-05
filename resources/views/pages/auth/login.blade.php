<x-layouts::auth title="Вход в MedLine">
    <div class="flex flex-col gap-6">
        <x-auth-header
            title="Вход в MedLine"
            description="Введите логин и пароль"
        />

        <x-auth-session-status
            class="text-center"
            :status="session('status')"
        />

        <form
            method="POST"
            action="{{ route('login.store') }}"
            class="flex flex-col gap-6"
        >
            @csrf

            <flux:input
                name="login"
                label="Логин"
                :value="old('login')"
                type="text"
                placeholder="Введите логин"
                required
                autofocus
                autocomplete="username"
            />

            <div class="relative">
                <flux:input
                    name="password"
                    label="Пароль"
                    type="password"
                    placeholder="Введите пароль"
                    required
                    autocomplete="current-password"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link
                        :href="route('password.request')"
                        class="absolute right-0 top-0 text-sm"
                        wire:navigate
                    >
                        Забыли пароль?
                    </flux:link>
                @endif
            </div>

            <flux:checkbox
                name="remember"
                label="Запомнить меня"
                :checked="old('remember')"
            />

            <flux:button
                type="submit"
                variant="primary"
                class="w-full"
            >
                Войти
            </flux:button>
        </form>

        @if (Route::has('register'))
            <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
                <span>Нет аккаунта?</span>

                <flux:link :href="route('register')" wire:navigate>
                    Зарегистрироваться
                </flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>