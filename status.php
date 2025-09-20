<section class="section">
  <div class="section-header">
    <h1><i class="fas fa-shield-alt"></i> Data Deletion Status</h1>
  </div>

  <div class="section-body text-center">
    <?php if($status=='no_data'): ?>
      <p class="text-danger">No Data Found.</p>
    <?php elseif($status=='pending' || $status=='received'): ?>
      <p class="text-warning">Your deletion request is pending approval.</p>
    <?php elseif($status=='completed'): ?>
      <p class="text-success">Your deletion request has been completed.</p>
    <?php else: ?>
      <p>Status: <?php echo $status; ?></p>
    <?php endif; ?>
  </div>
</section>
