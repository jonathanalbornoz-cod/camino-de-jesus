<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subtask extends Model
{
    // Campos que permitimos guardar masivamente
    protected $fillable = [
        'title',
        'description',
        'due_date',
        'is_completed',
        'completed_at',
        'task_id',
        'parent_id',
        'team_member_id',
        'assigned_by',
        'ai_suggestion',
        'is_approved',
        'approved_at',
        'approved_by',
        'position',
        'start_date'
    ];

    /**
     * Convertir campos automáticamente a tipos nativos.
     */
    protected $casts = [
        'due_date' => 'datetime',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
        'is_approved' => 'boolean',
        'approved_at' => 'datetime',
        'start_date' => 'datetime'
    ];

    // Se incluyen siempre al convertir el modelo a JSON, para que el panel de
    // tarea (frontend) reciba el estado de adelanto/retraso sin pedirlo aparte.
    protected $appends = ['due_diff_days', 'due_diff_label'];

    /**
     * Días de diferencia entre la fecha de vencimiento y el momento en que se
     * finalizó la tarea. Positivo = retraso, negativo = adelanto, null si no
     * aplica (sin fecha de vencimiento o aún no finalizada).
     */
    public function getDueDiffDaysAttribute(): ?int
    {
        if (!$this->due_date || !$this->completed_at) {
            return null;
        }

        $seconds = $this->completed_at->getTimestamp() - $this->due_date->getTimestamp();

        return (int) round($seconds / 86400);
    }

    /**
     * Texto legible del adelanto/retraso, listo para mostrar en la UI.
     */
    public function getDueDiffLabelAttribute(): ?string
    {
        $days = $this->due_diff_days;

        if ($days === null) {
            return null;
        }

        if ($days === 0) {
            return 'Entregada a tiempo';
        }

        $plural = fn ($n) => $n === 1 ? 'día' : 'días';

        if ($days > 0) {
            return "{$days} {$plural($days)} de retraso";
        }

        $early = abs($days);
        return "{$early} {$plural($early)} de anticipación";
    }

    /**
     * Una subtarea pertenece a una tarea (Categoría).
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Relación recursiva: Hijos (Subtareas de esta subtarea).
     * Esto permite el "Tree Structure" infinito de Asana.
     */
    public function children()
    {
        return $this->hasMany(Subtask::class, 'parent_id')->orderBy('position');
    }

    /**
     * Relación recursiva: Padre.
     */
    public function parent()
    {
        return $this->belongsTo(Subtask::class, 'parent_id');
    }

    /**
     * Comentarios de la subtarea.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function teamMember(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class);
    }

    public function assignedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }
}