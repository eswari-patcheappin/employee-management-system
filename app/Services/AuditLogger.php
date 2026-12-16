<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\User;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    public function record(
        User $actor,
        string $event,
        string $summary,
        ?Employee $employee,
        ?Model $subject,
        array $changes = []
    ): AuditLog {
        return AuditLog::create([
            'actor_id' => $actor->id,
            'employee_id' => $employee?->id,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'event' => $event,
            'summary' => $summary,
            'changes' => $this->normalizeChanges($changes),
            'created_at' => now(),
        ]);
    }

    public function created(
        User $actor,
        string $event,
        string $summary,
        Employee $employee,
        Model $subject,
        array $attributes
    ): AuditLog {
        $changes = [];

        foreach ($attributes as $field => $value) {
            $changes[$field] = [
                'from' => null,
                'to' => $value,
            ];
        }

        return $this->record($actor, $event, $summary, $employee, $subject, $changes);
    }

    public function updated(
        User $actor,
        string $event,
        string $summary,
        Employee $employee,
        Model $subject,
        array $before,
        array $after
    ): ?AuditLog {
        $changes = [];

        foreach ($after as $field => $value) {
            $oldValue = $before[$field] ?? null;

            if ($this->normalizeValue($oldValue) !== $this->normalizeValue($value)) {
                $changes[$field] = [
                    'from' => $oldValue,
                    'to' => $value,
                ];
            }
        }

        if ($changes === []) {
            return null;
        }

        return $this->record($actor, $event, $summary, $employee, $subject, $changes);
    }

    private function normalizeChanges(array $changes): array
    {
        foreach ($changes as $field => $change) {
            foreach (['from', 'to'] as $side) {
                if (array_key_exists($side, $change)) {
                    $changes[$field][$side] = $this->normalizeValue($change[$side]);
                }
            }
        }

        return $changes;
    }

    private function normalizeValue(mixed $value): mixed
    {
        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        return $value;
    }
}
