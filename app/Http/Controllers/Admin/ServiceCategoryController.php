<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveServiceCategoryRequest;
use App\Models\ServiceCategory;
use App\Traits\UploadAble;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceCategoryController extends BaseController
{
    use UploadAble;

    public function index(Request $request)
    {
        $this->seoInfo('Service Categories', 'Manage Adox service categories');

        $query = ServiceCategory::withCount('services')->orderBy('sort_order')->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        }

        $categories = $query->paginate(20)->withQueryString();

        return view('admin.services.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->seoInfo('Add Service Category', 'Create a new service category');

        return view('admin.services.categories.form', [
            'category' => new ServiceCategory(),
        ]);
    }

    public function store(SaveServiceCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['status'] = $request->boolean('status', true);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadOne($request->file('image'), 'services');
        }

        ServiceCategory::create($data);

        return redirect()
            ->route('admin.service-categories.index')
            ->with('success', 'Service category created successfully.');
    }

    public function edit(ServiceCategory $service_category)
    {
        $this->seoInfo('Edit Service Category', 'Update service category');

        return view('admin.services.categories.form', [
            'category' => $service_category,
        ]);
    }

    public function update(SaveServiceCategoryRequest $request, ServiceCategory $service_category)
    {
        $data = $request->validated();
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['status'] = $request->boolean('status');

        if ($request->hasFile('image')) {
            if ($service_category->image) {
                $this->deleteOne('services/' . $service_category->image);
            }
            $data['image'] = $this->uploadOne($request->file('image'), 'services');
        }

        $service_category->update($data);

        return redirect()
            ->route('admin.service-categories.index')
            ->with('success', 'Service category updated successfully.');
    }

    public function destroy(ServiceCategory $service_category)
    {
        if ($service_category->image) {
            $this->deleteOne('services/' . $service_category->image);
        }

        $service_category->delete();

        return redirect()
            ->route('admin.service-categories.index')
            ->with('success', 'Service category deleted successfully.');
    }
}
