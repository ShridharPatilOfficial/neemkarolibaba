<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Shared search + ordering for admin listing pages.
 *  - ?q=…        text search across the given columns
 *  - newest created first by default
 *  - ?sort=order display order (sort_order), used for drag-to-reorder lists
 */
trait FiltersAdminList
{
    /** Filter by the search box (?q=) across the given text columns. */
    protected function applySearch(Builder $query, array $columns): Builder
    {
        $term = trim((string) request('q', ''));
        if ($term === '') {
            return $query;
        }

        // Treat % and _ literally so a search for "50%" works as typed.
        $like = '%' . addcslashes(mb_substr($term, 0, 100), '%_\\') . '%';

        return $query->where(function (Builder $where) use ($columns, $like) {
            foreach ($columns as $column) {
                $where->orWhere($column, 'like', $like);
            }
        });
    }

    /**
     * Newest created first. Lists that support drag-to-reorder can switch to
     * display order with ?sort=order (that order is what the public site uses).
     */
    protected function applyListOrder(Builder $query, bool $supportsDisplayOrder = false): Builder
    {
        if ($supportsDisplayOrder && request('sort') === 'order') {
            return $query->orderBy('sort_order')->orderByDesc('created_at')->orderByDesc('id');
        }

        return $query->orderByDesc('created_at')->orderByDesc('id');
    }
}
