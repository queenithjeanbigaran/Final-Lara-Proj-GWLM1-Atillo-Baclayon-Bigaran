<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class MemberType extends Model {
    protected $fillable = ['code','name','borrow_limit'];
    protected function casts(): array { return ['borrow_limit' => 'integer']; }
    public function members(): HasMany { return $this->hasMany(LibraryMember::class); }
}
