<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class LibraryMember extends Model {
    protected $fillable = ['member_code','full_name','email','contact_number','member_type_id'];
    public function memberType(): BelongsTo { return $this->belongsTo(MemberType::class); }
}
