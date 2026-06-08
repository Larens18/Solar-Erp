<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class MentionableService
{
    public function modelClass(): string
    {
        return config('mentionables.model');
    }

    public function search(?string $query, ?int $limit = null): Collection
    {
        $modelClass = $this->modelClass();
        $columns    = config('mentionables.search_columns', []);
        $limit      = $limit ?? (int) config('mentionables.limit', 10);
        $scope      = config('mentionables.scope');

        $builder = $modelClass::query();

        if (is_callable($scope)) {
            $scope($builder);
        }

        if (!empty($query)) {
            $builder->where(function ($q) use ($columns, $query) {
                foreach ($columns as $col) {
                    $q->orWhere($col, 'like', '%' . $query . '%');
                }
            });
        }

        return $builder->limit($limit)->get()
            ->map(fn ($m) => $this->present($m));
    }

    public function findMany(array $ids): Collection
    {
        if (empty($ids)) {
            return collect();
        }
        $modelClass = $this->modelClass();
        return $modelClass::whereIn('id', $ids)->get()
            ->map(fn ($m) => $this->present($m));
    }

    public function present(Model $m): array
    {
        $cfg = config('mentionables.display', []);

        return [
            'id'       => $m->getKey(),
            'label'    => $this->callOrFallback($cfg['label'] ?? null, $m),
            'subtitle' => $this->callOrFallback($cfg['subtitle'] ?? null, $m),
            'avatar'   => $this->callOrFallback($cfg['avatar'] ?? null, $m),
        ];
    }

    private function callOrFallback($cb, Model $m)
    {
        if (is_callable($cb)) {
            return $cb($m);
        }
        return null;
    }
}
