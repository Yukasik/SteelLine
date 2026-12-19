<x-layouts::auth :title="__('Регистрация')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Регистрация в SteelLine')" :description="__('Заполните данные, чтобы подавать заявки на ремонт оборудования')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <flux:input
                name="lastname"
                :label="__('Фамилия')"
                :value="old('lastname')"
                type="text"
                required
                autofocus
                autocomplete="family-name"
                :placeholder="__('Введите фамилию')" />

            <flux:input
                name="firstname"
                :label="__('Имя')"
                :value="old('firstname')"
                type="text"
                required
                autocomplete="given-name"
                :placeholder="__('Введите имя')" />

            <flux:input
                name="middlename"
                :label="__('Отчество')"
                :value="old('middlename')"
                type="text"
                autocomplete="additional-name"
                :placeholder="__('Введите отчество')" />

            <flux:input
                x-data
                x-mask="+7 999 999-99-99"
                name="tel"
                :label="__('Телефон')"
                :value="old('tel')"
                type="tel"
                required
                autocomplete="tel" 
                placeholder="+7 900 000-00-00" />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Адрес электронной почты')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com" />

            <flux:input
                x-data
                x-on:input="$el.value = $el.value.replace(/[^a-zA-Z0-9_-]/g, '')"
                name="login"
                :label="__('Логин')"
                :description="__('Латинские буквы, цифры, «-» и «_»')"
                :value="old('login')"
                type="text"
                required
                autocomplete="username"
                placeholder="Введите логин" />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Пароль')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Введите пароль')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Повторите пароль')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Повторите пароль')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('Зарегистрироваться') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
