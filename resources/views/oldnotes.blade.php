<x-layout>
    <h1>Notes</h1>

    <h2>Add notes</h2>
    <form action="/notes" method="POST">
        @csrf
        <div>
            <textarea name="note" rows="4" cols="40" placeholder="Enter text notes..."></textarea>
        </div>
        <button type="submit" style="margin-top: 10px;">Save</button>
    </form>

    <hr style="margin: 20px 0;">

    <h2>Saved notes:</h2>
    @forelse ($notes as $note)
        <p>• {{ $note }}</p>
    @empty
        <p>No notes yet.</p>
    @endforelse
</x-layout>