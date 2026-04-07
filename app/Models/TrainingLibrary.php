<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TrainingLibrary extends Model
{
    use HasFactory;

    protected $table = 'training_library';

    protected $fillable = [
        'trainer_id', 'title', 'level', 'category',
        'description', 'file_path', 'file_type', 'is_shared',
    ];

    protected function casts(): array
    {
        return ['is_shared' => 'boolean'];
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }
}
