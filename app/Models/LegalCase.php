<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegalCase extends Model
{
    // 1. Свойства модели (должны быть в начале класса)
    protected $fillable = [
        'company_id',
        'user_id',
        'case_type_id',
        'title',
        'client_name',
        'case_number',
        'status'
    ];

    // 2. Связь с пользователем (автором дела)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // 3. Связь со справочником типов дел
    public function caseType(): BelongsTo
    {
        return $this->belongsTo(CaseType::class, 'case_type_id');
    }
}
