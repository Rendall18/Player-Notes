<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Spatie\Activitylog\Models\Activity;

final class PlayerNoteAuditTimelineFormatter
{
    private const AUDIT_FIELDS = [
        'content',
        'priority',
        'category_id',
        'is_confidential',
    ];

    /**
     * @return array<string, mixed>
     */
    public function format(Activity $activity, Collection $categories): array
    {
        $event = (string) $activity->event;
        $styles = $this->resolveEventStyles($event);
        $properties = $activity->properties->toArray();
        $attributes = (array) data_get($properties, 'attributes', []);
        $old = (array) data_get($properties, 'old', []);

        return [
            'event' => $event,
            'description' => (string) $activity->description,
            'dot_bg' => $styles['dot_bg'],
            'icon_bg' => $styles['icon_bg'],
            'icon_color' => $styles['icon_color'],
            'causer_name' => $activity->causer?->name,
            'causer_initial' => $activity->causer?->name
                ? mb_substr((string) $activity->causer->name, 0, 1, 'UTF-8')
                : null,
            'created_human' => $activity->created_at?->diffForHumans() ?? '',
            'field_changes' => $event === 'updated' && !empty($old)
                ? $this->extractUpdatedFieldChanges($attributes, $old, $categories)
                : [],
            'created_fields' => $event === 'created' && !empty($attributes)
                ? $this->extractCreatedFields($attributes, $categories)
                : [],
            'attachments_added' => $this->normalizeAttachments(
                (array) data_get($properties, 'attachments_added', []),
                true
            ),
            'attachments_deleted' => $this->normalizeAttachments(
                (array) data_get($properties, 'attachments_deleted', []),
                false
            ),
        ];
    }

    /**
     * @return array{dot_bg:string, icon_bg:string, icon_color:string}
     */
    private function resolveEventStyles(string $event): array
    {
        return match ($event) {
            'created' => [
                'dot_bg' => 'bg-emerald-500',
                'icon_bg' => 'bg-emerald-100',
                'icon_color' => 'text-emerald-600',
            ],
            'updated' => [
                'dot_bg' => 'bg-indigo-500',
                'icon_bg' => 'bg-indigo-100',
                'icon_color' => 'text-indigo-600',
            ],
            'deleted' => [
                'dot_bg' => 'bg-rose-500',
                'icon_bg' => 'bg-rose-100',
                'icon_color' => 'text-rose-600',
            ],
            default => [
                'dot_bg' => 'bg-gray-400',
                'icon_bg' => 'bg-gray-100',
                'icon_color' => 'text-gray-500',
            ],
        };
    }

    /**
     * @param array<string, mixed> $updatedAttributes
     * @param array<string, mixed> $oldAttributes
     * @return array<int, array{label:string, old:string, new:string}>
     */
    private function extractUpdatedFieldChanges(
        array $updatedAttributes,
        array $oldAttributes,
        Collection $categories
    ): array {
        $changes = [];

        foreach ($updatedAttributes as $field => $newValue) {
            if (!in_array($field, self::AUDIT_FIELDS, true)) {
                continue;
            }

            $oldValue = $oldAttributes[$field] ?? null;
            if ($oldValue === $newValue) {
                continue;
            }

            $changes[] = [
                'label' => $this->fieldLabel($field),
                'old' => $this->formatFieldValue($field, $oldValue, $categories),
                'new' => $this->formatFieldValue($field, $newValue, $categories),
            ];
        }

        return $changes;
    }

    /**
     * @param array<string, mixed> $attributes
     * @return array<int, array{label:string, value:string}>
     */
    private function extractCreatedFields(array $attributes, Collection $categories): array
    {
        $createdFields = [];

        foreach (self::AUDIT_FIELDS as $field) {
            if (!array_key_exists($field, $attributes)) {
                continue;
            }

            $createdFields[] = [
                'label' => $this->fieldLabel($field),
                'value' => $this->formatFieldValue($field, $attributes[$field], $categories),
            ];
        }

        return $createdFields;
    }

    private function fieldLabel(string $field): string
    {
        return match ($field) {
            'content' => 'Contenido',
            'priority' => 'Prioridad',
            'category_id' => 'Categoría',
            'is_confidential' => 'Confidencial',
            default => $field,
        };
    }

    private function formatFieldValue(string $field, mixed $value, Collection $categories): string
    {
        if ($field === 'category_id') {
            if (!$value) {
                return 'Sin categoría';
            }

            return (string) ($categories->get((int) $value) ?? 'Sin categoría');
        }

        if ($field === 'priority') {
            return match ((string) $value) {
                'normal' => 'Normal',
                'high' => 'Alta',
                'critical' => 'Crítica',
                default => ucfirst((string) $value),
            };
        }

        if ($field === 'is_confidential') {
            return $this->toBoolean($value) ? 'Sí' : 'No';
        }

        return (string) $value;
    }

    private function toBoolean(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return (int) $value === 1;
        }

        return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * @param array<int, mixed> $attachments
     * @return array<int, array{id:?int, name:string, type:string, url:?string}>
     */
    private function normalizeAttachments(array $attachments, bool $allowUrl): array
    {
        return collect($attachments)
            ->map(function ($rawAttachment) use ($allowUrl) {
                $attachment = is_array($rawAttachment) ? $rawAttachment : (array) $rawAttachment;

                $id = isset($attachment['id']) && is_numeric($attachment['id'])
                    ? (int) $attachment['id']
                    : null;
                $name = (string) ($attachment['name'] ?? $attachment['file_name'] ?? 'Archivo');
                $fileName = (string) ($attachment['file_name'] ?? $name);
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                return [
                    'id' => $id,
                    'name' => $name,
                    'type' => $ext !== '' ? strtoupper($ext) : 'FILE',
                    'url' => $allowUrl && $id
                        ? route('player-notes.media.show', ['media' => $id], false)
                        : null,
                ];
            })
            ->values()
            ->all();
    }
}
