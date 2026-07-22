<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait ApiFilterable
{
    protected function applySearch(Builder $query, Request $request, array $searchable): Builder
    {
        $search = $request->input('search');
        if (!$search) {
            return $query;
        }

        $query->where(function (Builder $q) use ($search, $searchable) {
            foreach ($searchable as $field) {
                $q->orWhere($field, 'LIKE', "%{$search}%");
            }
        });

        return $query;
    }

    protected function applyFilters(Builder $query, Request $request, array $filterable): Builder
    {
        foreach ($filterable as $field => $type) {
            $value = $request->input($field);
            if ($value === null) {
                continue;
            }

            match ($type) {
                'exact'    => $query->where($field, $value),
                'like'     => $query->where($field, 'LIKE', "%{$value}%"),
                'gt'       => $query->where($field, '>', $value),
                'gte'      => $query->where($field, '>=', $value),
                'lt'       => $query->where($field, '<', $value),
                'lte'      => $query->where($field, '<=', $value),
                'between'  => $query->whereBetween($field, explode(',', $value)),
                default    => $query->where($field, $value),
            };
        }

        return $query;
    }

    protected function applySort(Builder $query, Request $request, array $sortable, string $defaultSort = 'created_at', string $defaultDir = 'desc'): Builder
    {
        $sort = $request->input('sort', $defaultSort);
        $dir  = $request->input('dir', $defaultDir);

        if (in_array($sort, $sortable)) {
            $query->orderBy($sort, $dir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy($defaultSort, $defaultDir);
        }

        return $query;
    }

    protected function applyPagination($query, Request $request, int $defaultPerPage = 15)
    {
        $perPage = $request->input('per_page', $defaultPerPage);

        if ($perPage === 'all') {
            return $query->get();
        }

        return $query->paginate((int) $perPage);
    }
}
