<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\SaveServiceRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Traits\UploadAble;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends BaseController
{
    use UploadAble;

    public function index(Request $request)
    {
        $this->seoInfo('Services', 'Manage Adox services');

        $query = Service::with('serviceCategory')
            ->orderBy('service_category_id')
            ->orderBy('sort_order')
            ->orderBy('title');

        if ($request->filled('category')) {
            $query->where('service_category_id', $request->integer('category'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $services = $query->paginate(25)->withQueryString();
        $categories = ServiceCategory::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.services.index', compact('services', 'categories'));
    }

    public function create()
    {
        $this->seoInfo('Add Service', 'Create a new service');

        $categories = ServiceCategory::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.services.form', [
            'service'    => new Service(),
            'categories' => $categories,
        ]);
    }

    public function store(SaveServiceRequest $request)
    {
        $data = $this->prepareData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadOne($request->file('image'), 'services');
        }

        Service::create($data);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        $this->seoInfo('Edit Service', 'Update service');

        $categories = ServiceCategory::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.services.form', compact('service', 'categories'));
    }

    public function update(SaveServiceRequest $request, Service $service)
    {
        $data = $this->prepareData($request);

        if ($request->hasFile('image')) {
            if ($service->image) {
                $this->deleteOne('services/' . $service->image);
            }
            $data['image'] = $this->uploadOne($request->file('image'), 'services');
        }

        $service->update($data);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        if ($service->image) {
            $this->deleteOne('services/' . $service->image);
        }

        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }

    protected function prepareData(SaveServiceRequest $request): array
    {
        $data = $request->validated();
        $category = ServiceCategory::find($data['service_category_id']);

        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
        $data['category'] = $category?->slug;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['status'] = $request->boolean('status');

        $data['features'] = $this->decodeJsonField($data['features_json'] ?? null);
        $data['faqs'] = $this->decodeJsonField($data['faqs_json'] ?? null);
        unset($data['features_json'], $data['faqs_json']);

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
