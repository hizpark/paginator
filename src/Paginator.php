<?php

declare(strict_types=1);

namespace ChangHorizon\Paginator;

use InvalidArgumentException;

final class Paginator
{
    private const ELLIPSIS = '&hellip;';

    private int $totalRows;

    private int $pageSize;

    private int $pageNumber;

    private int $totalPages;

    public function __construct(int $totalRows, int $pageSize, int $pageNumber = 1)
    {
        if ($totalRows < 0) {
            throw new InvalidArgumentException('Total rows cannot be less than 0');
        }
        $this->totalRows = $totalRows;

        if ($pageSize < 1) {
            throw new InvalidArgumentException('Page size cannot be less than 1');
        }
        $this->pageSize = $pageSize;

        $this->totalPages = max(1, (int)ceil($this->totalRows / $this->pageSize));

        if ($pageNumber < 1) {
            throw new InvalidArgumentException('Page number cannot be less than 1');
        }
        $this->pageNumber = min($pageNumber, $this->totalPages);
    }

    public function totalRows(): int
    {
        return $this->totalRows;
    }

    public function pageSize(): int
    {
        return $this->pageSize;
    }

    /**
     * @return int[]
     */
    public function queryRange(): array
    {
        return [$this->limitForQuery(), $this->offsetForQuery()];
    }

    public function limitForQuery(): int
    {
        return $this->pageSize;
    }

    public function offsetForQuery(): int
    {
        return $this->pageSize * ($this->pageNumber - 1);
    }

    public function totalPages(): int
    {
        return $this->totalPages;
    }

    public function currentPage(): int
    {
        return $this->pageNumber;
    }

    public function firstPage(): int
    {
        return 1;
    }

    public function lastPage(): int
    {
        return $this->totalPages;
    }

    public function prevNumber(): ?int
    {
        $currentPage = $this->currentPage();

        return ($currentPage > 1) ? $currentPage - 1 : null;
    }

    public function nextNumber(): ?int
    {
        $currentPage = $this->currentPage();

        return ($currentPage < $this->totalPages) ? $currentPage + 1 : null;
    }

    public function hasPrev(): bool
    {
        return $this->prevNumber() !== null;
    }

    public function hasNext(): bool
    {
        return $this->nextNumber() !== null;
    }

    /**
     * @return array<int, string|int>
     */
    public function pageNumbers(int $showLength = 7): array
    {
        if ($showLength % 2 === 0) {
            throw new InvalidArgumentException('Page numbers show length must be an odd number');
        }

        if ($showLength < 1) {
            throw new InvalidArgumentException('Page numbers show length cannot be less than 1');
        }

        $currentPage = $this->currentPage();

        if ($this->totalPages <= $showLength) {
            return range(1, $this->totalPages);
        }

        if ($showLength == 1) {
            return [$currentPage];
        }

        if ($showLength == 3) {
            if (in_array($currentPage, [1, $this->totalPages], true)) {
                return [1, self::ELLIPSIS, $this->totalPages];
            }

            return [1, $currentPage, $this->totalPages];
        }

        $offsetLength      = (int)(($showLength - 5) / 2);
        $symmetricalLength = (int)(($showLength - 1) / 2);

        if ($currentPage <= 1 + $symmetricalLength) {
            return array_merge(
                range(1, 1 + $symmetricalLength + $offsetLength),
                [self::ELLIPSIS, $this->totalPages],
            );
        }

        if ($currentPage >= $this->totalPages - $symmetricalLength) {
            return array_merge(
                [1, self::ELLIPSIS],
                range($this->totalPages - $symmetricalLength - $offsetLength, $this->totalPages),
            );
        }

        return array_merge(
            [1, self::ELLIPSIS],
            range($currentPage - $offsetLength, $currentPage + $offsetLength),
            [self::ELLIPSIS, $this->totalPages],
        );
    }
}
