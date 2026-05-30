<div class="form-grid">
    <label>Nama Kategori <input type="text" name="name" value="{{ old('name', $category->name) }}" required></label>
    <label>Slug <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="otomatis jika kosong"></label>
    <label>Urutan <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}"></label>
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))> Aktif</label>
    <label class="full">Deskripsi <textarea name="description" rows="4">{{ old('description', $category->description) }}</textarea></label>
</div>
<div class="form-actions"><button class="btn primary" type="submit">Simpan</button><a href="{{ route('admin.categories.index') }}">Batal</a></div>
