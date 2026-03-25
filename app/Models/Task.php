<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    protected $fillable = ['project_id', 'title', 'description', 'priority', 'status', 'estimated_hours'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Subtask::class);
    }

    protected static function booted(): void
    {
        static::updating(function (Task $task) {
            if ($task->isDirty('status') && $task->status === 'terminada') {
                $task->subtasks()->update(['status' => 'terminada']);
            }
        });
    }

    public static array $priorities = ['alta', 'media', 'baja'];
    public static array $statuses = ['backlog', 'en_progreso', 'testing', 'terminada'];

    public function getPriorityColorAttribute(): string
    {
        return match ($this->priority) {
            'alta' => 'red',
            'media' => 'yellow',
            'baja' => 'green',
            default => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'backlog' => 'Backlog',
            'en_progreso' => 'En Progreso',
            'testing' => 'Testing',
            'terminada' => 'Terminada',
            default => $this->status,
        };
    }
}
