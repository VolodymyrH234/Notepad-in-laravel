<x-layout>
    <h1 class="text-3xl font-bold mb-6">Тестування компонентів daisyUI</h1>

    {{-- 1. Navbar --}}
    <section class="mb-8">
        <h2 class="text-xl font-semibold mb-3">1. Navbar</h2>
        <div class="navbar bg-base-100 rounded-box shadow">
            <div class="navbar-start">
                <span class="font-bold px-4">Бренд</span>
            </div>
            <div class="navbar-center">
                <span class="text-sm opacity-70">Центральна частина</span>
            </div>
            <div class="navbar-end">
                <button class="btn btn-primary btn-sm">Дія</button>
            </div>
        </div>
    </section>

    {{-- 2. Buttons --}}
    <section class="mb-8">
        <h2 class="text-xl font-semibold mb-3">2. Buttons</h2>
        <div class="flex flex-wrap gap-2">
            <button class="btn">Default</button>
            <button class="btn btn-primary">Primary</button>
            <button class="btn btn-secondary">Secondary</button>
            <button class="btn btn-accent">Accent</button>
            <button class="btn btn-success">Success</button>
            <button class="btn btn-error">Error</button>
            <button class="btn btn-outline btn-primary">Outline</button>
        </div>
    </section>

    {{-- 3. Card --}}
    <section class="mb-8">
        <h2 class="text-xl font-semibold mb-3">3. Card</h2>
        <div class="card bg-base-100 w-96 shadow-md">
            <div class="card-body">
                <h3 class="card-title">Заголовок картки</h3>
                <p>Приклад картки daisyUI з використанням семантичних кольорів теми.</p>
                <div class="card-actions justify-end">
                    <button class="btn btn-primary btn-sm">Детальніше</button>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Input --}}
    <section class="mb-8">
        <h2 class="text-xl font-semibold mb-3">4. Input та Fieldset</h2>
        <fieldset class="fieldset bg-base-100 border border-base-300 p-4 rounded-box w-96">
            <legend class="fieldset-legend">Контактні дані</legend>
            <input type="text" class="input w-full" placeholder="Введіть ваше ім'я" />
        </fieldset>
    </section>

    {{-- 5. Alert --}}
    <section class="mb-8 space-y-2">
        <h2 class="text-xl font-semibold mb-3">5. Alerts</h2>
        <div role="alert" class="alert alert-info">
            <span>Інформаційне повідомлення (alert-info).</span>
        </div>
        <div role="alert" class="alert alert-success">
            <span>Операцію виконано успішно (alert-success).</span>
        </div>
        <div role="alert" class="alert alert-error">
            <span>Виникла помилка під час перевірки (alert-error).</span>
        </div>
    </section>

    {{-- 6. Modal --}}
    <section class="mb-8">
        <h2 class="text-xl font-semibold mb-3">6. Modal</h2>
        <button class="btn btn-primary" onclick="demo_modal.showModal()">Відкрити модальне вікно</button>

        <dialog id="demo_modal" class="modal">
            <div class="modal-box">
                <h3 class="text-lg font-bold">Привіт!</h3>
                <p class="py-4">Це модальне вікно daisyUI, яке працює на стандартному HTML-тегу dialog.</p>
                <div class="modal-action">
                    <form method="dialog">
                        <button class="btn">Закрити</button>
                    </form>
                </div>
            </div>
        </dialog>
    </section>
</x-layout>