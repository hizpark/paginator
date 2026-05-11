# Paginator

> PHP pagination made easy

![License](https://img.shields.io/github/license/changhorizon/paginator?style=flat-square)
![Latest Version](https://img.shields.io/packagist/v/changhorizon/paginator?style=flat-square)
![PHP Version](https://img.shields.io/badge/php-8.2--8.4-blue?style=flat-square)
![Static Analysis](https://img.shields.io/badge/static_analysis-PHPStan-blue?style=flat-square)
![Tests](https://img.shields.io/badge/tests-PHPUnit-brightgreen?style=flat-square)
[![codecov](https://codecov.io/gh/changhorizon/paginator/branch/main/graph/badge.svg)](https://codecov.io/gh/changhorizon/paginator)
![CI](https://github.com/changhorizon/paginator/actions/workflows/ci.yml/badge.svg?style=flat-square)

Flexible pagination for PHP applications.

## ✨ 特性

- Calculate total pages, current page, previous and next pages.
- Generate page numbers for navigation with ellipsis support.
- Provides query limits and offsets for database queries.
- Handles edge cases like first page, last page, and single-page scenarios.
- Fully typed and compatible with PHP 8+.

## 📦 安装

```bash
composer require changhorizon/paginator
```

## 📂 目录结构

```txt
src
└── Paginator.php
```

## 🚀 用法示例

### 示例 1：基础分页导航

```php
use ChangHorizon\Paginator\Paginator;

// 假设总共有 120 条记录，每页 10 条，当前在第 5 页
$paginator = new Paginator(totalRows: 120, pageSize: 10, pageNumber: 5);

// 当前页码
echo $paginator->currentPage(); // 5

// 总页数
echo $paginator->totalPages(); // 12

// 上一页 / 下一页
echo $paginator->prevNumber(); // 4
echo $paginator->nextNumber(); // 6

// 页码数组（用于显示分页导航）
print_r($paginator->pageNumbers());
// 输出示例: [1, '…', 4, 5, 6, '…', 12]
```

### 示例 2：结合数据库查询分页

```php
use ChangHorizon\Paginator\Paginator;
use PDO;

// 假设数据库有 120 条记录，每页 10 条，当前第 3 页
$totalRows  = 120;
$pageSize   = 10;
$pageNumber = 3;

$paginator = new Paginator($totalRows, $pageSize, $pageNumber);

// PDO 查询示例
$pdo = new PDO('mysql:host=localhost;dbname=testdb', 'user', 'pass');
$stmt = $pdo->prepare('SELECT * FROM posts LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $paginator->limitForQuery(), PDO::PARAM_INT);
$stmt->bindValue(':offset', $paginator->offsetForQuery(), PDO::PARAM_INT);
$stmt->execute();

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 打印结果
print_r($rows);
```

## 🔍 静态分析

使用 PHPStan 工具进行静态分析，确保代码的质量和一致性：

```bash
composer stan
```

## 🎯 代码风格

使用 PHP-CS-Fixer 工具检查代码风格：

```bash
composer cs:chk
```

使用 PHP-CS-Fixer 工具自动修复代码风格问题：

```bash
composer cs:fix
```

## ✅ 单元测试

执行 PHPUnit 单元测试：

```bash
composer test
```

执行 PHPUnit 单元测试并生成代码覆盖率报告：

```bash
composer test:coverage
```

## 🤝 贡献指南

欢迎 Issue 与 PR，建议遵循以下流程：

1. Fork 仓库
2. 创建新分支进行开发
3. 提交 PR 前请确保测试通过、风格一致
4. 提交详细描述

## 📜 License

MIT License. See the [LICENSE](LICENSE) file for details.

## 📐 接口说明

### Paginator

```php
namespace ChangHorizon\Paginator;

class Paginator
{
    public function __construct(int $totalRows, int $pageSize, int $pageNumber = 1);
    public function totalPages(): int;
    public function currentPage(): int;
    public function firstPage(): int;
    public function lastPage(): int;
    public function prevNumber(): ?int;
    public function nextNumber(): ?int;
    public function hasPrev(): bool;
    public function hasNext(): bool;
    public function limitForQuery(): int;
    public function offsetForQuery(): int;
    public function queryRange(): array;
    public function pageNumbers(int $showLength = 7): array;
}
```

