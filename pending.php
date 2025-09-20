
<section class="section">
  <div class="section-header">
    <h1><i class="fas fa-clock"></i> <?php echo $page_title; ?></h1>
  </div>

  <div class="section-body">
    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
        <?php echo $this->session->flashdata('success'); ?>
      </div>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead class="thead-light">
          <tr>
            <th>ID</th>
            <th>FB User</th>
            <th>Page</th>
            <th>Status</th>
            <th>Created</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($requests)): ?>
            <?php foreach($requests as $r): ?>
              <tr>
                <td><?php echo $r['id']; ?></td>
                <td><?php echo $r['fb_user_id']; ?></td>
                <td><?php echo $r['page_id']; ?></td>
                <td><span class="badge badge-warning"><?php echo $r['status']; ?></span></td>
                <td><?php echo $r['created_at']; ?></td>
                <td>
                  <a href="<?php echo site_url('spreadspeed_data_deletion/approve/'.$r['id']); ?>"
                     class="btn btn-sm btn-success">
                    <i class="fas fa-check"></i> Approve
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="6" class="text-center">No pending requests</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

