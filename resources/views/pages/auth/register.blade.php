<x-layouts::auth title="Регистрация">
    <div class="flex flex-col gap-6">
        <x-auth-header
            title="Регистрация в MedLine"
            description="Заполните данные, чтобы записываться к врачу"
        />

        <x-auth-session-status
            class="text-center"
            :status="session('status')"
        />

        <form
            method="POST"
            action="{{ route('register.store') }}"
            class="flex flex-col gap-6"
        >
            @csrf

            <flux:input
                name="lastname"
                label="Фамилия"
                :value="old('lastname')"
                type="text"
                required
                autofocus
                autocomplete="family-name"
            />

            <flux:input
                name="firstname"
                label="Имя"
                :value="old('firstname')"
                type="text"
                required
                autocomplete="given-name"
            />

            <flux:input
                name="middlename"
                label="Отчество"
                :value="old('middlename')"
                type="text"
                autocomplete="additional-name"
            />

            <flux:input
                name="tel"
                label="Телефон"
                :value="old('tel')"
                type="tel"
                placeholder="+7 900 000-00-00"
                required
                autocomplete="tel"
            />

            <flux:input
                name="email"
                label="Адрес электронной почты"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
            />

            <flux:input
                name="login"
                label="Логин"
                :value="old('login')"
                type="text"
                required
                autocomplete="username"
            />

            <flux:input
                name="password"
                label="Пароль"
                type="password"
                required
                autocomplete="new-password"
                viewable
            />

            <flux:input
                name="password_confirmation"
                label="Повторите пароль"
                type="password"
                required
                autocomplete="new-password"
                viewable
            />

            <flux:button
                type="submit"
                variant="primary"
                class="w-full"
            >
                Зарегистрироваться
            </flux:button>
        </form>

        <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>Уже есть аккаунт?</span>

            <flux:link :href="route('login')" wire:navigate>
                Войти
            </flux:link>
        </div>
    </div>
</x-layouts::auth>