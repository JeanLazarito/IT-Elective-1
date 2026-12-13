<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Sorts a query by the column the user clicked in the table heading (?sort=key&dir=asc|desc).
     * $columns maps each sortable key to a column name or raw SQL expression; any other key falls back to the default.
     */
    protected function applySort($query, Request $request, array $columns, ?string $default = null, string $defaultDir = 'asc')
    {
        $key = array_key_exists((string) $request->sort, $columns) ? $request->sort : $default;
        if ($key === null) {
            return $query;
        }
        $dir = $request->sort === $key ? ($request->dir === 'desc' ? 'desc' : 'asc') : $defaultDir;
        $column = $columns[$key];

        return str_contains($column, '(')
            ? $query->reorder()->orderByRaw("$column $dir")
            : $query->reorder()->orderBy($column, $dir);
    }
}
