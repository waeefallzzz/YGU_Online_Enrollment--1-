<div class="dashboard-panel-heading">
  <h3>Admission applications<?php if ($pendingApplications !== null) { ?> (<?php echo number_format($pendingApplications['count']); ?>)<?php } ?></h3>
  <a href="applications.php?status=pending">View pending applications</a>
</div>
<?php if ($pendingApplications === null) { ?>
  <p class="empty">Admission applications could not be loaded.</p>
<?php } elseif (!$pendingApplications['rows']) { ?>
  <p class="empty">No admission applications are waiting for review.</p>
<?php } else { ?>
  <table class="table">
    <thead><tr><th scope="col">Applicant</th><th scope="col">Program</th><th scope="col">Submitted</th></tr></thead>
    <tbody>
      <?php foreach ($pendingApplications['rows'] as $application) { ?>
        <tr>
          <td>
            <a href="applications.php?id=<?php echo (int) $application['id']; ?>"><?php echo e($application['full_name']); ?></a>
            <br><span class="muted"><?php echo e($application['reference']); ?></span>
          </td>
          <td><?php echo e($application['program']); ?></td>
          <td><?php echo e(date('M j, Y', strtotime($application['submitted_at']))); ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
<?php } ?>
