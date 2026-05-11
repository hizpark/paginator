<?php

declare(strict_types=1);

namespace ChangHorizon\Paginator\Tests;

use ChangHorizon\Paginator\Paginator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class PaginatorTest extends TestCase
{
    public function testTotalPages(): void
    {
        $paginator = new Paginator(totalRows: 50, pageSize: 10);
        $this->assertSame(5, $paginator->totalPages());

        // 最少1页
        $paginator = new Paginator(totalRows: 0, pageSize: 10);
        $this->assertSame(1, $paginator->totalPages());
    }

    public function testCurrentPage(): void
    {
        $paginator = new Paginator(totalRows: 50, pageSize: 10, pageNumber: 3);
        $this->assertSame(3, $paginator->currentPage());

        // 超出总页数时自动修正
        $paginator = new Paginator(totalRows: 50, pageSize: 10, pageNumber: 10);
        $this->assertSame(5, $paginator->currentPage());
    }

    public function testPrevNextNumber(): void
    {
        $paginator = new Paginator(totalRows: 50, pageSize: 10, pageNumber: 1);
        $this->assertNull($paginator->prevNumber());
        $this->assertSame(2, $paginator->nextNumber());

        $paginator = new Paginator(totalRows: 50, pageSize: 10, pageNumber: 5);
        $this->assertSame(4, $paginator->prevNumber());
        $this->assertNull($paginator->nextNumber());
    }

    public function testLimitOffsetForQuery(): void
    {
        $paginator = new Paginator(totalRows: 50, pageSize: 10, pageNumber: 3);
        $this->assertSame(10, $paginator->limitForQuery());
        $this->assertSame(20, $paginator->offsetForQuery());
    }

    public function testPageNumbersBasic(): void
    {
        // 情况 1: totalPages <= showLength，不会出现省略号
        $paginator = new Paginator(totalRows: 50, pageSize: 10, pageNumber: 3); // totalPages = 5
        $pages     = $paginator->pageNumbers(7);
        $this->assertSame([1, 2, 3, 4, 5], $pages);

        // 情况 2: totalPages > showLength，会出现省略号
        $paginator = new Paginator(totalRows: 120, pageSize: 10, pageNumber: 6); // totalPages = 12
        $pages     = $paginator->pageNumbers(7);
        $this->assertContains('&hellip;', $pages);
        $this->assertContains(1, $pages);
        $this->assertContains(12, $pages);
    }

    public function testInvalidArguments(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Paginator(totalRows: -1, pageSize: 10);

        $this->expectException(InvalidArgumentException::class);
        new Paginator(totalRows: 10, pageSize: 0);

        $this->expectException(InvalidArgumentException::class);
        $paginator = new Paginator(totalRows: 10, pageSize: 5);
        $paginator->pageNumbers(4); // 偶数长度抛异常
    }
}
