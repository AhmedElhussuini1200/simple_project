<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\CategoryRepositoryInterface;
use App\Models\Category;


class CategoryService
{
    protected $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $data = $this->categoryRepository->index($request);
            return response()->json($data);
        }
        return view('dashboard.categories.index');
    }

    public function store(array $data)
    {
        return $this->categoryRepository->store($data);
    }

    public function update(array $data, Category $category)
    {
        return $this->categoryRepository->update($data, $category);
    }

    public function destroy($request, Category $priority)
    {
        return $this->categoryRepository->destroy($request, $category);
    }

    public function deleteSelected($request)
    {
        return $this->categoryRepository->deleteSelected($request);
    }

    public function restoreSelected($request)
    {
        return $this->categoryRepository->restoreSelected($request);
    }

    public function restore($request, Category $priority)
    {
        return $this->categoryRepository->restore($request, $category);
    }
}
