<?php

namespace App\Http\Controllers\v1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuthorResource;
use App\Models\Admin\Author;
use App\Models\Preset\PresetCounter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::select('*')->with([
            'books:book_id,author_id,title',
            'status:status_id,status_name',
        ])->cursorPaginate(10);

        if ($authors->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No authors found',
                'data' => []
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => AuthorResource::collection($authors),
            'pagination' => [
                'perPage' => $authors->perPage(),
                'nextPageUrl' => $authors->nextPageUrl(),
                'previousPageUrl' => $authors->previousPageUrl(),
            ],
        ], 200);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:225'],
            'email' => 'required|email|unique:authors,email',
            'password' => 'required|string|min:8',
        ]);

        $authorId = PresetCounter::generateCustomId('AUTHOR');
        Author::create([
            'author_id' => $authorId,
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => $validatedData['password'],
            'created_by' => Auth::guard('authors')->id() ?? $authorId ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Author created successfully',
        ], 201);
    }

    public function show(string $id)
    {
        $author = Author::with([
            'books:book_id,author_id,title',
            'status:status_id,status_name',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new AuthorResource($author),
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $author = Author::findOrFail($id);
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:225'],
            'email' => 'required|string|email|unique:authors,email,' . $id . ',author_id',
            'password' => ['required', 'string', 'min:8'],
            'statusId' => 'nullable|exists:preset_statuses,status_id',
        ]);

        $author->update([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => $validatedData['password'],
            'status_id' => $validatedData['statusId'],
            'updated_by' => Auth::guard('authors')->id() ?? $author->author_id ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Author updated successfully',
        ], 200);
    }

    public function destroy(string $id)
    {
        $author = Author::findOrFail($id);
        $author->delete();

        return response()->json([
            'success' => true,
            'message' => 'Author deleted successfully',
        ], 200);
    }
}
