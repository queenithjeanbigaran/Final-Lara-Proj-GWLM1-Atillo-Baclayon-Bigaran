
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'library_member_id',
        'book_id',
        'reservation_date',
        'expires_at',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'expires_at' => 'date',
        ];
    }

    public function libraryMember(): BelongsTo
    {
        return $this->belongsTo(LibraryMember::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
