<x-layout title="Реєстрація">
    <div class="card bg-base-100 shadow-md max-w-md mx-auto">
        <div class="card-body">
            <h1 class="card-title text-2xl mb-4">Реєстрація</h1>

            <form method="POST" action="/register" class="space-y-4">
                @csrf

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Ім'я</legend>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="input w-full" required>
                    @error('name')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Email</legend>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="input w-full" required>
                    @error('email')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Пароль</legend>
                    <input type="password" id="password" name="password" class="input w-full" required>
                    @error('password')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Підтвердження пароля</legend>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="input w-full" required>
                </fieldset>

                <div class="card-actions justify-end pt-2">
                    <button type="submit" class="btn btn-primary w-full">Зареєструватися</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>