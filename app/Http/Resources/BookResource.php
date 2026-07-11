<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'bookId' => $this->book_id,
            'title' => $this->title,
            'isbn' => $this->isbn,
            'publicationYear' => $this->publication_year,
            'authorId' => $this->author_id,
            'statusId' => $this->status_id,
            'createdBy' => $this->created_by,
            'updatedBy' => $this->updated_by,
            'createdAt' => Carbon::parse($this->created_at)->toDateTimeString(),
            'updatedAt' => Carbon::parse($this->updated_at)->toDateTimeString(),
            'author' => [
                'id' => $this->author_id ?? null,
                'name' => $this->author?->name ?? null,
            ],
            'status' => [
                'id' => $this->status_id ?? null,
                'name' => $this->status?->status_name ?? null,
            ],
        ];
    }
}
