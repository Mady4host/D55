
<section class="section">
  <div class="section-header">
    <h1><i class="fas fa-history"></i> <?php echo $page_title; ?></h1>
  </div>

  <div class="section-body">
    <div class="table-responsive">
      <table class="table table-striped table-bordered">
        <thead class="thead-dark">
          <tr>
            <th>ID</th>
            <th>Status</th>
            <th>User</th>
            <th>Page</th>
            <th>Created</th>
            <th>Processed</th>
            <th>Result</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($requests)): ?>
            <?php foreach($requests as $r): ?>
              <tr>
                <td><?php echo $r['id']; ?></td>
                <td>
                  <?php if($r['status']=='completed'): ?>
                    <span class="badge badge-success">Completed</span>
                  <?php elseif($r['status']=='failed'): ?>
                    <span class="badge badge-danger">Failed</span>
                  <?php else: ?>
                    <span class="badge badge-secondary"><?php echo ucfirst($r['status']); ?></span>
                  <?php endif; ?>
                </td>
                <td><?php echo $r['fb_user_id']; ?></td>
                <td><?php echo $r['page_id']; ?></td>
                <td><?php echo $r['created_at']; ?></td>
                <td><?php echo $r['processed_at']; ?></td>
                <td><?php echo $r['result_message']; ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="7" class="text-center">No history found</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

