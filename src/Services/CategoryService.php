<?php

declare(strict_types=1);

namespace FinTrack\Services;

use FinTrack\Models\Category;
use FinTrack\Repositories\CategoryRepository;
use RuntimeException;

final class CategoryService
{
    public function __construct(private CategoryRepository $categories)
    {
    }

    public function create(int $userId, string $name, string $type): Category
    {
        $category = $this->categories->create($userId, $name, $type);

        if ($category === null) {
            throw new RuntimeException('Could not create the category.');
        }

        return $category;
    }

    public function list(int $userId): array
    {
        return $this->categories->findByUser($userId);
    }
}
