<x-layout>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Нотатки</h1>

        @can('create', App\Models\Note::class)
            <a href="/notes/create" class="btn btn-primary">+ Додати нову нотатку</a>
        @endcan
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        @forelse ($notes as $note)
            <div class="card bg-base-100 shadow-md">
                <div class="card-body">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="card-title text-base">{{ $note->title }}</h2>
                        <span class="badge badge-outline">{{ $note->status }}</span>
                    </div>

                    <p class="my-2 text-base-content/80">{{ Str::limit($note->description, 80) }}</p>

                    <div class="card-actions justify-end mt-2">
                        @can('view', $note)
                            <a href="/notes/{{ $note->id }}" class="btn btn-sm btn-ghost">Переглянути</a>
                        @endcan

                        @can('update', $note)
                            <a href="/notes/{{ $note->id }}/edit" class="btn btn-sm btn-outline btn-primary">Редагувати</a>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <div role="alert" class="alert col-span-2">
                <span>Поки що немає жодної нотатки. Створіть першу!</span>
            </div>
        @endforelse
    </div>
</x-layout>