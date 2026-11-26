<?php
// Shared event form fields. Variables: $event (array), $errors (array), $form_action.
?>
<?php if ($errors): ?><div class="alert alert-danger"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= e($form_action) ?>" class="form-card">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="form-grid">
<label class="full-field">Event name<input name="event_name" maxlength="150" required value="<?= e($event['event_name'] ?? '') ?>"></label>
<label>Category<input name="category" maxlength="60" required placeholder="Workshop, Cultural, Sports..." value="<?= e($event['category'] ?? '') ?>"></label>
<label>Location<input name="location" maxlength="180" required value="<?= e($event['location'] ?? '') ?>"></label>
<label>Event date<input type="date" name="event_date" required min="<?= date('Y-m-d') ?>" value="<?= e($event['event_date'] ?? '') ?>"></label>
<label>Event time<input type="time" name="event_time" required value="<?= e($event['event_time'] ?? '') ?>"></label>
<label>Capacity<input type="number" name="capacity" min="1" max="10000" required value="<?= e($event['capacity'] ?? '50') ?>"></label>
<label>Status<select name="status"><option value="published" <?= (($event['status'] ?? 'published') === 'published') ? 'selected' : '' ?>>Published</option><option value="draft" <?= (($event['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft</option></select></label>
<label class="full-field">Description<textarea name="description" rows="6" required maxlength="5000"><?= e($event['description'] ?? '') ?></textarea></label>
</div>
<div class="form-actions"><button class="btn btn-primary" type="submit">Save event →</button><a class="btn btn-ghost" href="dashboard.php">Cancel</a></div>
</form>
