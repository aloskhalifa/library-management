<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'authorId' => $this->author_id,
            'name' => $this->name,
            'email' => $this->email,
            'lastLoginAt' => Carbon::parse($this->last_login_at)->diffForHumans(),
            'createdBy' => $this->created_by,
            'updatedBy' => $this->updated_by,
            'createdAt' => Carbon::parse($this->created_at)->toDateTimeString(),
            'updatedAt' => Carbon::parse($this->updated_at)->toDateTimeString(),
            'books' => $this->books->map(function ($book) {
                return [
                    'id' => $book->book_id,
                    'title' => $book->title,
                ];
            }),
            'status' => [
                'id' => $this->status_id ?? null,
                'name' => $this->status?->status_name ?? null,
            ],
        ];
    }
}
