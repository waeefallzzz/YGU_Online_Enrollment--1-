<?php
	session_start();
include('logcheck.php');
	include('includes/conn.php');
	
	
?>
<?php
$role = 'admin';
$pageTitle = 'Manage Users';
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
    <h1>Registered users</h1>
    <p>Manage student login accounts and view registered students.</p>
  </div>
  <div class="actions">
    <a class="btn btn-gold" href="addnewuser.php">+ Add user</a>
  </div>
</div>

<?php if (isset($_SESSION['student_account_notice'])) { ?>
  <p class="alert alert-success" role="status"><?php echo e($_SESSION['student_account_notice']); ?></p>
  <?php unset($_SESSION['student_account_notice']); ?>
<?php } ?>

<div class="card table-wrap" id="students">
  <h2>Registered students</h2>
  <table id="datatables" class="display">
    <thead>
      <tr>
        <th>Student ID</th>
        <th>Student Name</th>
        <th>Program</th>
        <th>Year Level</th>
        <th>Username</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
<?php
$getusers = mysqli_query($conn, "SELECT student.*, account.username FROM studenttbl AS student LEFT JOIN usertbl AS account ON account.ID = student.accountID AND account.user_type = 'student'");
if (!$getusers || mysqli_num_rows($getusers) == 0) {
    echo "<tr><td colspan='6' class='center'>No Entries</td></tr>";
} else {
    while ($getrows = mysqli_fetch_array($getusers)) { ?>
      <tr>
        <td><?php echo e($getrows['studnum']); ?></td>
        <td><?php echo e($getrows['fname'] . ' ' . $getrows['minitial'] . ' ' . $getrows['lname']); ?></td>
        <td><?php echo e($getrows['course']); ?></td>
        <td><?php echo e($getrows['yearlvl']); ?></td>
        <td><?php echo $getrows['username'] === null ? '&mdash;' : e($getrows['username']); ?></td>
        <td>
          <div class="row-actions">
            <?php if ($getrows['username'] !== null) { ?>
              <a href="studentaccount.php?id=<?php echo e($getrows['ID']); ?>">Edit login</a>
            <?php } ?>
            <a class="link-danger" href="deletecurruser.php?accid=<?php echo e($getrows['ID']); ?>" onclick="return confirm('Are you sure?');">Delete</a>
          </div>
        </td>
      </tr>
<?php }
} ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
