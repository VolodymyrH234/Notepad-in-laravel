<x-layout>
    <div class="card bg-base-100 shadow-md max-w-xl mx-auto">
        <div class="card-body">
            <div class="flex items-center justify-between gap-2 mb-2">
                <div>
                    <span class="text-xs opacity-60">ID #{{ $note->id }}</span>
                    <h1 class="card-title text-2xl">{{ $note->title }}</h1>
                </div>
                <span class="badge badge-primary">{{ $note->status }}</span>
            </div>

            <p class="py-4 text-lg">{{ $note->description }}</p>

            <div class="card-actions justify-between items-center pt-4 border-t border-base-200">
                <a href="/notes" class="btn btn-ghost btn-sm">← Назад до списку</a>

                <div class="flex gap-2">
                    @can('update', $note)
                        <a href="/notes/{{ $note->id }}/edit" class="btn btn-outline btn-primary btn-sm">Редагувати</a>
                    @endcan

                    @can('delete', $note)
                        <form method="POST" action="/notes/{{ $note->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-error btn-sm">Видалити</button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-layout>