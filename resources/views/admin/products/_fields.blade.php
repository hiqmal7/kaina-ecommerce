<div class="space-y-4">
    <div>
        <label for="name" class="mb-1 block text-sm">{{ 'Nama' }}</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required
               class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
    </div>

    @if (!isset($product))
        <div>
            <label for="slug" class="mb-1 block text-sm">Slug (opsional — auto jika kosong)</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug') }}"
                   class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
        </div>
    @endif

    <div>
        <label for="category_id" class="mb-1 block text-sm">Kategori</label>
        <select id="category_id" name="category_id" required
                class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? null) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
                  class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="material_care" class="mb-1 block text-sm">Material & perawatan</label>
        <textarea id="material_care" name="material_care" rows="2"
                  class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">{{ old('material_care', $product->material_care ?? '') }}</textarea>
    </div>

    <div>
        <label for="base_price" class="mb-1 block text-sm">Harga (Rp)</label>
        <input type="number" id="base_price" name="base_price" min="0" step="1" required
               value="{{ old('base_price', $product->base_price ?? '') }}"
               class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $product->is_active ?? true)) class="rounded-sm border-neutral-300">
        Aktif (tampil di storefront)
    </label>
</div>
