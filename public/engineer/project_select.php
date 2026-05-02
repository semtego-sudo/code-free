<select class="form-select my-2" name="project_id" required>
  <?php foreach ($projects as $p): ?>
    <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
  <?php endforeach; ?>
</select>
