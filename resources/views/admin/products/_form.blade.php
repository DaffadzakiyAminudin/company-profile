<div class="form-grid">
    <label>Nama Produk <input type="text" name="name" value="{{ old('name', $product->name) }}" required></label>
    <label>Slug <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="otomatis jika kosong"></label>
    <label>Kategori <select name="category_id"><option value="">Tanpa kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></label>
    <label>Tag <input type="text" name="tag" value="{{ old('tag', $product->tag) }}"></label>
    <label class="full">Deskripsi Singkat <textarea name="short_description" rows="3" required>{{ old('short_description', $product->short_description) }}</textarea></label>
    <label class="full">Deskripsi Detail <textarea name="description" rows="6">{{ old('description', $product->description) }}</textarea></label>
    <label class="full">Spesifikasi / poin keunggulan <textarea name="specs" rows="5" placeholder="Satu poin per baris">{{ old('specs', implode("\n", $product->specs ?? [])) }}</textarea></label>
    <label>Urutan <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}"></label>
    <label>Gambar <input type="file" name="image" accept="image/*"></label>
    <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Produk unggulan</label>
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> Aktif</label>
</div>
<div class="form-actions"><button class="btn primary" type="submit">Simpan</button><a href="{{ route('admin.products.index') }}">Batal</a></div>
