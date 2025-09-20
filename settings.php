

<section class="section">
  <div class="section-header">
    <h1><i class="fas fa-user-shield"></i> <?php echo $page_title; ?></h1>
  </div>

  <div class="section-body">
    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
        <?php echo $this->session->flashdata('success'); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="form-group">
        <label>Callback URL</label>
        <input type="text" class="form-control" name="callback_url"
               value="<?php echo $settings['callback_url']; ?>" readonly>
        <small class="form-text text-muted">
          انسخ هذا الرابط وضعه في Facebook App Dashboard → Data Deletion Callback
        </small>
      </div>

      <div class="form-check">
        <input type="checkbox" class="form-check-input" name="auto_delete" id="auto_delete"
               <?php if($settings['auto_delete']) echo 'checked'; ?>>
        <label class="form-check-label" for="auto_delete">Enable Auto Deletion</label>
      </div>

      <div class="form-check">
        <input type="checkbox" class="form-check-input" name="real_delete" id="real_delete"
               <?php if($settings['real_delete']) echo 'checked'; ?>>
        <label class="form-check-label" for="real_delete">Enable Real Deletion (Irreversible)</label>
      </div>

      <br>
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Save Settings
      </button>
    </form>
  </div>
</section>
