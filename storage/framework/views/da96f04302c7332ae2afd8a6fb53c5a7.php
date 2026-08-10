<?php $news = $news ?? null; ?>
<div class="mb-3">
    <label class="form-label">Title *</label>
    <input type="text" name="title" class="form-control" value="<?php echo e(old('title', $news->title ?? '')); ?>" required>
</div>
<div class="mb-3">
    <label class="form-label">Cover Image</label>
    <input type="file" name="cover_image" class="form-control" accept="image/*">
</div>
<div class="mb-3">
    <label class="form-label">Excerpt</label>
    <textarea name="excerpt" class="form-control" rows="2" maxlength="500"><?php echo e(old('excerpt', $news->excerpt ?? '')); ?></textarea>
</div>
<div class="mb-3">
    <label class="form-label">Content *</label>
    <textarea name="content" class="form-control" rows="10" required><?php echo e(old('content', $news->content ?? '')); ?></textarea>
</div>
<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
        <option value="published" <?php if(old('status', $news->status ?? '') == 'published'): echo 'selected'; endif; ?>>Published</option>
        <option value="draft" <?php if(old('status', $news->status ?? '') == 'draft'): echo 'selected'; endif; ?>>Draft</option>
    </select>
</div>
<?php /**PATH C:\xampp\htdocs\CricZone\resources\views/news/_form.blade.php ENDPATH**/ ?>