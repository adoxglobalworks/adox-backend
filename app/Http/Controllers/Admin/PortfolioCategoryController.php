<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SavePortfolioCategoryRequest;
use App\Models\PortfolioCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfolioCategoryController extends BaseController
{
    public function index(Request $request)
    {
        $this->seoInfo('Portfolio Categories', 'Manage Adox portfolio categories');

        $query = PortfolioCategory::withCount('portfolios')
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        }

        $categories = $query->paginate(20)->withQueryString();

        return view('admin.portfolios.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->seoInfo('Add Portfolio Category', 'Create a new portfolio category');

        return view('admin.portfolios.categories.form', [
            'category' => new PortfolioCategory(),
        ]);
    }

    public function store(SavePortfolioCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['status'] = $request->boolean('status', true);

        PortfolioCategory::create($data);

        return redirect()
            ->route('admin.portfolio-categories.index')
            ->with('success', 'Portfolio category created successfully.');
    }

    public function edit(PortfolioCategory $portfolio_category)
    {
        $this->seoInfo('Edit Portfolio Category', 'Update portfolio category');

        return view('admin.portfolios.categories.form', [
            'category' => $portfolio_category,
        ]);
    }

    public function update(SavePortfolioCategoryRequest $request, PortfolioCategory $portfolio_category)
    {
        $data = $request->validated();
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['status'] = $request->boolean('status');

        $portfolio_category->update($data);

        return redirect()
            ->route('admin.portfolio-categories.index')
            ->with('success', 'Portfolio category updated successfully.');
    }

    public function destroy(PortfolioCategory $portfolio_category)
    {
        $portfolio_category->delete();

        return redirect()
            ->route('admin.portfolio-categories.index')
            ->with('success', 'Portfolio category deleted successfully.');
    }
}
