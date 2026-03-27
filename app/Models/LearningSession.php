<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LearningSession extends Model
{
    /** @use HasFactory<\Database\Factories\LearningSessionFactory> */
    use HasFactory;

    protected $fillable = [
        'topic',
        'author',
        'icon',
        'status',
        'content',
        'sources',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content' => 'array',
            'sources' => 'array',
        ];
    }
}
