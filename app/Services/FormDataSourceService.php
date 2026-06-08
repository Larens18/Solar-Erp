<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class FormDataSourceService
{
    /**
     * Return [['key' => 'brands', 'label' => 'Brand'], ...] for the builder UI.
     */
    public function available(): array
    {
        $cfg = config('form_data_sources', []);
        $out = [];
        foreach ($cfg as $key => $def) {
            $out[] = ['key' => $key, 'label' => $def['label'] ?? $key];
        }
        return $out;
    }

    public function exists(string $sourceKey): bool
    {
        return array_key_exists($sourceKey, config('form_data_sources', []));
    }

    /**
     * Search a source. Returns [{value, label}, ...].
     */
    public function search(string $sourceKey, ?string $query, int $limit = 30): Collection
    {
        $def = $this->definition($sourceKey);
        if (!$def) return collect();

        $modelClass = $def['model'];
        $builder = $modelClass::query();

        if (!empty($def['scope']) && is_callable($def['scope'])) {
            $def['scope']($builder);
        }

        if (!empty($query) && !empty($def['search_columns'])) {
            $builder->where(function ($q) use ($def, $query) {
                foreach ($def['search_columns'] as $col) {
                    $q->orWhere($col, 'like', '%' . $query . '%');
                }
            });
        }

        return $builder->limit($limit)->get()
            ->map(fn ($m) => $this->present($def, $m));
    }

    /**
     * Resolve specific IDs to label objects (for pre-population).
     */
    public function resolve(string $sourceKey, array $ids): Collection
    {
        $def = $this->definition($sourceKey);
        if (!$def || empty($ids)) return collect();

        $modelClass = $def['model'];
        return $modelClass::whereIn('id', $ids)->get()
            ->map(fn ($m) => $this->present($def, $m));
    }

    /**
     * Verify the given IDs all exist in the source. Returns array of valid IDs only.
     */
    public function filterValidIds(string $sourceKey, array $ids): array
    {
        $def = $this->definition($sourceKey);
        if (!$def || empty($ids)) return [];

        $modelClass = $def['model'];
        return $modelClass::whereIn('id', $ids)->pluck('id')->map(fn ($x) => (int) $x)->all();
    }

    private function definition(string $key): ?array
    {
        return config('form_data_sources.' . $key);
    }

    private function present(array $def, Model $m): array
    {
        $label = null;
        if (!empty($def['display']) && is_callable($def['display'])) {
            $label = $def['display']($m);
        } elseif (!empty($def['label_column'])) {
            $label = $m->{$def['label_column']};
        }
        return [
            'value' => $m->getKey(),
            'label' => (string) ($label ?? "#{$m->getKey()}"),
        ];
    }
}
