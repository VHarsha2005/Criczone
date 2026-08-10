@php $news = $news ?? null; @endphp
<div class="mb-3">
    <label class="form-label">Title *</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $news->title ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Cover Image</label>
    <input type="file" name="cover_image" class="form-control" accept="image/*">
</div>
<div class="mb-3">
    <label class="form-label">Excerpt</label>
    <textarea name="excerpt" class="form-control" rows="2" maxlength="500">{{ old('excerpt', $news->excerpt ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Content *</label>
    <textarea name="content" class="form-control" rows="10" required>{{ old('content', $news->content ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
        <option value="published" @selected(old('status', $news->status ?? '') == 'published')>Published</option>
        <option value="draft" @selected(old('status', $news->status ?? '') == 'draft')>Draft</option>
    </select>
</div>
