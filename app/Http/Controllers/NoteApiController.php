<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Models\Note;
use Illuminate\Http\JsonResponse;

class NoteApiController extends Controller
{
    // GET /api/notes — список усіх нотаток (200 OK)
    public function index(): JsonResponse
    {
        return response()->json(Note::all(), 200);
    }

    // POST /api/notes — створення нової нотатки (201 Created)
    public function store(StoreNoteRequest $request): JsonResponse
    {
        $note = Note::create($request->validated());

        return response()->json($note, 201);
    }

    // GET /api/notes/{note} — перегляд однієї нотатки (200 OK)
    public function show(Note $note): JsonResponse
    {
        return response()->json($note, 200);
    }

    // PATCH /api/notes/{note} — оновлення нотатки (200 OK)
    public function update(StoreNoteRequest $request, Note $note): JsonResponse
    {
        $note->update($request->validated());

        return response()->json($note, 200);
    }

    // DELETE /api/notes/{note} — видалення нотатки (204 No Content)
    public function destroy(Note $note): JsonResponse
    {
        $note->delete();

        return response()->json(null, 204);
    }
}