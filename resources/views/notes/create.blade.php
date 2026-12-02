<x-layout>
    <div class="card bg-base-100 shadow-md max-w-xl mx-auto">
        <div class="card-body">
            <h1 class="card-title text-2xl mb-4">Створити нотатку</h1>

            <form action="/notes" method="POST" class="space-y-4">
                @csrf

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Заголовок</legend>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" class="input w-full" placeholder="Наприклад: Список покупок">
                    @error('title')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Опис нотатки</legend>
                    <textarea name="description" id="description" rows="4" class="textarea w-full" placeholder="Введіть текст нотатки...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Статус</legend>
                    <select name="status" id="status" class="select w-full">
                        <option value="pending" @selected(old('status') === 'pending')>Очікує (pending)</option>
                        <option value="in_progress" @selected(old('status') === 'in_progress')>В процесі (in_progress)</option>
                        <option value="completed" @selected(old('status') === 'completed')>Виконано (completed)</option>
                    </select>
                    @error('status')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="card-actions justify-end pt-2">
                    <a href="/notes" class="btn btn-ghost">Назад</a>
                    <button type="submit" class="btn btn-primary">Зберегти</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>