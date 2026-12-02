<x-layout>
    <div class="card bg-base-100 shadow-md max-w-xl mx-auto">
        <div class="card-body">
            <h1 class="card-title text-2xl mb-4">Редагувати нотатку #{{ $note->id }}</h1>

            <form action="/notes/{{ $note->id }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Заголовок</legend>
                    <input type="text" name="title" id="title" value="{{ old('title', $note->title) }}" class="input w-full">
                    @error('title')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Опис нотатки</legend>
                    <textarea name="description" id="description" rows="4" class="textarea w-full">{{ old('description', $note->description) }}</textarea>
                    @error('description')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Статус</legend>
                    <select name="status" id="status" class="select w-full">
                        <option value="pending" @selected(old('status', $note->status) === 'pending')>Очікує (pending)</option>
                        <option value="in_progress" @selected(old('status', $note->status) === 'in_progress')>В процесі (in_progress)</option>
                        <option value="completed" @selected(old('status', $note->status) === 'completed')>Виконано (completed)</option>
                    </select>
                    @error('status')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="card-actions justify-end pt-2">
                    <a href="/notes/{{ $note->id }}" class="btn btn-ghost">Скасувати</a>
                    <button type="submit" class="btn btn-primary">Оновити</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>