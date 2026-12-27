<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SavePortfolioRequest;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Traits\UploadAble;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfolioController extends BaseController
{
    use UploadAble;

    public function index(Request $request)
    {
        $this->seoInfo('Portfolios', 'Manage Adox portfolios');

        $query = Portfolio::with('portfolioCategory')
            ->orderBy('portfolio_category_id')
            ->orderBy('sort_order')
            ->orderByDesc('created_at');

        if ($request->filled('category')) {
            $query->where('portfolio_category_id', $request->integer('category'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('client_name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $portfolios = $query->paginate(20)->withQueryString();
        $categories = PortfolioCategory::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.portfolios.index', compact('portfolios', 'categories'));
    }

    public function create()
    {
        $this->seoInfo('Add Portfolio', 'Create a new portfolio item');

        $categories = PortfolioCategory::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.portfolios.form', [
            'portfolio'  => new Portfolio(),
            'categories' => $categories,
        ]);
    }

    public function store(SavePortfolioRequest $request)
    {
        $data = $this->prepareData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadOne($request->file('image'), 'portfolios');
        }

        Portfolio::create($data);

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portfolio item created successfully.');
    }

    public function edit(Portfolio $portfolio)
    {
        $this->seoInfo('Edit Portfolio', 'Update portfolio item');

        $categories = PortfolioCategory::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.portfolios.form', compact('portfolio', 'categories'));
    }

    public function update(SavePortfolioRequest $request, Portfolio $portfolio)
    {
        $data = $this->prepareData($request);

        if ($request->hasFile('image')) {
            if ($portfolio->image) {
                $this->deleteOne('portfolios/' . $portfolio->image);
            }
            $data['image'] = $this->uploadOne($request->file('image'), 'portfolios');
        }

        $portfolio->update($data);

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portfolio item updated successfully.');
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->image) {
            $this->deleteOne('portfolios/' . $portfolio->image);
        }

        $portfolio->delete();

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portfolio item deleted successfully.');
    }

    protected function prepareData(SavePortfolioRequest $request): array
    {
        $data = $request->validated();
        $category = PortfolioCategory::find($data['portfolio_category_id']);

        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
        $data['category'] = $category?->slug;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['status'] = $request->boolean('status');

        $data['results'] = $this->decodeJsonField($data['results_json'] ?? null);
        unset($data['results_json']);

        return $data;
    }

    protected function decodeJsonField(?string $value): ?array
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : null;
    }
}
