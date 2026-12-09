<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class VariablePerPagePaginator extends LengthAwarePaginator
{
    protected int $firstPagePerPage;

    protected int $subsequentPerPage;

    /**
     * Create a paginator with distinct page sizes for the first and subsequent pages.
     */
    public function __construct(
        $items,
        int $total,
        int $firstPagePerPage,
        int $subsequentPerPage,
        ?int $currentPage = null,
        array $options = [],
    ) {
        $this->firstPagePerPage = max(1, $firstPagePerPage);
        $this->subsequentPerPage = max(1, $subsequentPerPage);

        $pageName = $options['pageName'] ?? 'page';
        $resolvedPage = $currentPage ?: static::resolveCurrentPage($pageName);
        $validPage = $this->isValidPageNumber($resolvedPage) ? (int) $resolvedPage : 1;

        $perPage = $validPage === 1 ? $this->firstPagePerPage : $this->subsequentPerPage;

        parent::__construct($items, $total, $perPage, $validPage, $options);

        $this->lastPage = self::calculateLastPage($total, $this->firstPagePerPage, $this->subsequentPerPage);
    }

    /**
     * Calculate the last page number accounting for a different first-page size.
     */
    public static function calculateLastPage(int $total, int $firstPagePerPage, int $subsequentPerPage): int
    {
        $firstPagePerPage = max(1, $firstPagePerPage);
        $subsequentPerPage = max(1, $subsequentPerPage);

        if ($total <= $firstPagePerPage) {
            return 1;
        }

        return 1 + (int) ceil(($total - $firstPagePerPage) / $subsequentPerPage);
    }

    /**
     * Calculate the SQL offset for a given page number.
     */
    public static function calculateOffset(int $currentPage, int $firstPagePerPage, int $subsequentPerPage): int
    {
        $firstPagePerPage = max(1, $firstPagePerPage);
        $subsequentPerPage = max(1, $subsequentPerPage);

        if ($currentPage <= 1) {
            return 0;
        }

        return $firstPagePerPage + (($currentPage - 2) * $subsequentPerPage);
    }

    /**
     * Get the 1-based number of the first item in the current slice.
     */
    public function firstItem(): ?int
    {
        if ($this->items->isEmpty()) {
            return null;
        }

        return self::calculateOffset($this->currentPage, $this->firstPagePerPage, $this->subsequentPerPage) + 1;
    }

    /**
     * Paginate an Eloquent query with a custom first-page limit and uniform subsequent limits.
     */
    public static function paginateQuery(
        Builder $query,
        int $firstPagePerPage,
        int $subsequentPerPage,
        string $pageName = 'page',
        ?int $page = null,
    ): self {
        $firstPagePerPage = max(1, $firstPagePerPage);
        $subsequentPerPage = max(1, $subsequentPerPage);

        $resolvedPage = $page ?? Paginator::resolveCurrentPage($pageName);
        $currentPage = filter_var($resolvedPage, FILTER_VALIDATE_INT) !== false && (int) $resolvedPage >= 1
            ? (int) $resolvedPage
            : 1;

        $total = (clone $query)->toBase()->getCountForPagination();
        $offset = self::calculateOffset($currentPage, $firstPagePerPage, $subsequentPerPage);
        $limit = $currentPage === 1 ? $firstPagePerPage : $subsequentPerPage;

        $items = $total > 0 && $offset < $total
            ? (clone $query)->offset($offset)->limit($limit)->get()
            : $query->getModel()->newCollection();

        return new self(
            items: $items,
            total: $total,
            firstPagePerPage: $firstPagePerPage,
            subsequentPerPage: $subsequentPerPage,
            currentPage: $currentPage,
            options: [
                'path' => Paginator::resolveCurrentPath(),
                'pageName' => $pageName,
            ],
        );
    }
}
