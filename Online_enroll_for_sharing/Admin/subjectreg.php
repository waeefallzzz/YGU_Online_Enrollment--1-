<?php
	session_start();
include('logcheck.php');
	include('includes/conn.php');
	
	
?>
<?php
$role = 'admin';
$pageTitle = 'Manage Courses';
$extraHead = <<<'EOT'
<script src="js/jquery-1.7.min.js"></script>
<script src="js/jquery.dataTables.js"></script>
<script>
  /* DataTables adds search, sorting and paging to the table with id="datatables".
     aaSorting [[2,"desc"]] = sort by the 3rd column, descending. */
  $(document).ready(function () {
    $('#datatables').dataTable({ "sPaginationType": "full_numbers", "aaSorting": [[2, "desc"]] });
  });
</script>
EOT;
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>Courses</h1>
    <p>All courses offered for enrollment.</p>
  </div>
  <div class="actions">
    <a class="btn btn-gold" href="addnewsubj.php">+ Add course</a>
  </div>
</div>

<div class="card table-wrap">
  <table id="datatables" class="display">
    <thead>
      <tr>
        <th>Course Code</th>
        <th>Course Name</th>
        <th># of Units</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
<?php
$getusers = mysqli_query($conn, "SELECT * FROM subjecttbl");
if (mysqli_num_rows($getusers) == 0) {
    echo "<tr><td colspan='4' class='center'>No Entries</td></tr>";
} else {
    while ($getrows = mysqli_fetch_array($getusers)) { ?>
      <tr>
        <td><?php echo e($getrows['subjectcode']); ?></td>
        <td><?php echo e($getrows['subjecttitle']); ?></td>
        <td><?php echo e($getrows['numofunits']); ?></td>
        <td><a class="link-danger" href="deletecurrsubj.php?accid=<?php echo e($getrows['ID']); ?>" onclick="return confirm('Are you sure?');">Delete</a></td>
      </tr>
<?php }
} ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
