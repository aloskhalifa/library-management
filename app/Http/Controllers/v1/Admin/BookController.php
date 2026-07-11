<?php

namespace App\Http\Controllers\v1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Admin\Book;
use App\Models\Preset\PresetCounter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::select('*')->with([
            'author:author_id,name,email',
            'status:status_id,status_name',
        ])->cursorPaginate(10);

        if ($books->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No books found',
                'data' => []
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => BookResource::collection($books),
            'pagination' => [
                'perPage' => $books->perPage(),
                'nextPageUrl' => $books->nextPageUrl(),
                'previousPageUrl' => $books->previousPageUrl(),
            ],
        ], 200);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'authorId' => 'required|exists:authors,author_id',
            'title' => 'required|string|max:225',
            'isbn' => 'required|string|unique:books,isbn',
            'publicationYear' => 'required|integer|digits:4|min:1000|max:' . date('Y'),
        ]);

        $bookId = PresetCounter::generateCustomId('BOOK');
        Book::create([
            'book_id' => $bookId,
            'author_id' => $validatedData['authorId'],
            'title' => $validatedData['title'],
            'isbn' => $validatedData['isbn'],
            'publication_year' => $validatedData['publicationYear'],
            'created_by' => Auth::guard('authors')->id() ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Book created successfully',
        ], 201);
    }

    public function show(string $id)
    {
        $book = Book::with([
            'author:author_id,name',
            'status:status_id,status_name',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new BookResource($book),
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);
        $validatedData = $request->validate([
            'authorId' => 'required|string|exists:authors,author_id',
            'title' => 'required|string|min:2|max:225',
            'isbn' => 'required|string|unique:books,isbn,' . $id . ',book_id',
            'publicationYear' => 'required|date_format:Y',
            'statusId' => 'required|integer|exists:preset_statuses,status_id',
        ]);

        $book->update([
            'author_id' => $validatedData['authorId'],
            'title' => $validatedData['title'],
            'isbn' => $validatedData['isbn'],
            'publication_year' => $validatedData['publicationYear'],
            'status_id' => $validatedData['statusId'],
            'updated_by' => Auth::guard('authors')->id() ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Book updated successfully',
        ], 200);
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book deleted successfully',
        ], 200);
    }
}
