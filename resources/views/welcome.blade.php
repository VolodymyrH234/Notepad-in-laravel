<x-layout title="Нотатник">
    {{-- Головний блок привітання --}}
    <div class="hero bg-base-100 rounded-box shadow-md py-10 px-6 mb-8">
        <div class="hero-content text-center">
            <div class="max-w-lg">
                <h1 class="text-4xl font-bold">Нотатник</h1>
                <p class="py-4 text-base-content/80">
                    Простий та зручний вебзастосунок для збереження ваших ідей, списків завдань і важливих записів в одному місці.
                </p>

                <div class="flex flex-wrap justify-center gap-3 mt-2">
                    @auth
                        <a href="/notes" class="btn btn-primary">Мої нотатки</a>
                        <a href="/notes/create" class="btn btn-outline">+ Створити нотатку</a>
                    @endauth

                    @guest
                        <a href="/register" class="btn btn-primary">Почати роботу</a>
                        <a href="/login" class="btn btn-outline">Увійти в кабінет</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    {{-- Короткий опис можливостей --}}
    <div class="grid gap-4 md:grid-cols-3">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-lg">Зручний облік</h2>
                <p class="text-sm text-base-content/70">
                    Створюйте нотатки із заголовками, змінюйте статуси виконання та редагуйте їх у будь-який момент.
                </p>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-lg">Приватність</h2>
                <p class="text-sm text-base-content/70">
                    Кожен акаунт має власний захищений простір — ваші записи доступні лише вам.
                </p>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-lg">Сповіщення</h2>
                <p class="text-sm text-base-content/70">
                    Миттєва фіксація нових записів із фоновою відправкою листів через чергу завдань.
                </p>
            </div>
        </div>
    </div>
</x-layout>