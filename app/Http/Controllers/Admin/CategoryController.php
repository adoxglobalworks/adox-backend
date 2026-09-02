<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveCategoryRequest;
use App\Models\CareerCategory;
use App\Services\CareerService;
use Illuminate\Http\Request;

class CategoryController extends BaseController
{
    protected CareerService $careerService;

    public function __construct(CareerService $careerService)
    {
        $this->careerService = $careerService;
    }

    /**
     * Display a listing of categories.
     */
    public function index(Request $request)
    {
       
        if ($request->ajax()) {
            $categories = CareerCategory::select([
                'id',
                'name',
                'slug',
                'description',
                'sort_order',
                'status',
                'updated_at'
            ])->get();

            return response()->json(['data' => $categories]);
        }

        $this->seoInfo('Categories Management', 'Careers');

        return view('admin.careers.categories.index');
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        $this->seoInfo('Add New Category', 'Careers');

        return view('admin.careers.categories.form');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(SaveCategoryRequest $request)
    {
        $this->careerService->saveCategory($request->validated());

        return redirect()
            ->route('admin.careers.categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(CareerCategory $category)
    {
        
        $this->seoInfo('Edit Category', 'Careers');

        return view('admin.careers.categories.form', compact('category'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(SaveCategoryRequest $request, CareerCategory $category)
    {
        $this->careerService->saveCategory($request->validated(), $category);

        return redirect()
            ->route('admin.careers.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(CareerCategory $category)
    {
        // Prevent deleting if category has job posts
        if ($category->careers()->count() > 0) {
            return redirect()
                ->route('admin.careers.categories.index')
                ->with('error', 'Cannot delete category because it has associated job posts.');
        }

        $this->careerService->deleteCategory($category);

        return redirect()
            ->route('admin.careers.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
