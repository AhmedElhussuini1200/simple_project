<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\CategoryService;
use App\Http\Requests\Dashboard\UpdateCategoryRequest;
use App\Http\Requests\Dashboard\StorerCategoryRequest;
use Illuminate\Http\Request;
use App\Models\Category;



class CategoryController extends Controller
{
    protected $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

     public function index(Request $request)
    {
        $this->authorize('view_categories');
        return $this->service->index($request);
    }

    public function store(StorerCategoryRequest $request)
    {
        $this->authorize('create_categories');
        return $this->service->store($request->validated());
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $this->authorize('update_categories');
        return $this->service->update($request->validated(), $category);
    }

    public function destroy(Request $request, Category $category)
    {
        $this->authorize('delete_categories');
        return $this->service->destroy($request, $category);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_categories');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_categories');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Category $category)
    {
        $this->authorize('delete_categories');
        return $this->service->restore($request, $category);
    }
}
