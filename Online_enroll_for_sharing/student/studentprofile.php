<?php
	session_start();
include('logcheck.php');
	$getID=$_SESSION['userID'];
	include('includes/conn.php');
	
	$getprofile=mysqli_query($conn, "SELECT * FROM studenttbl WHERE accountID = '$getID'");
	$rows=mysqli_fetch_array($getprofile);
	
	$getacc=mysqli_query($conn, "SELECT username FROM usertbl WHERE ID = '$getID'");
	$rowacc=mysqli_fetch_array($getacc);
	
		$username=$rowacc['username'];
		
		$course=$rows['course'];
		$yrlvlsec=$rows['yearlvl'];
		$snum=$rows['studnum'];
		
		$fname=$rows['fname'];
		$minitial=$rows['minitial'];
		$lname=$rows['lname'];
		$fullname= $fname." ".$minitial." ".$lname;
		
		$gender=$rows['gender'];
		$bdate=$rows['birthdate'];
		
		$address=$rows['address'];
		$cnum=$rows['contact'];
		$email=$rows['emailaddress'];
		
		
		$fathername=$rows['fathername'];
		$mothername=$rows['mothername'];
		$guardianname=$rows['guardianname'];
		
		$civilstatus=$rows['civilstatus'];
		$bplace=$rows['birthplace'];
		
		$elemschool=$rows['elemschool'];
		$yrelem=$rows['dategradelem'];
		$hsschool=$rows['hsschool'];
		$yrgradhs=$rows['datehsgrad'];
		$lastschool=$rows['lastgrad'];
		$yrlast=$rows['datelastgrad'];
		$gradaddresslast=$rows['addresslastgrad'];
	
	
?>
<?php
$role = 'student';
$pageTitle = 'Profile';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div><h1>My profile</h1><p>Your account and personal information.</p></div>
  <a class="btn btn-ghost" href="../contact.php">Contact the Registrar</a>
</div>

<div class="card">
  <h2>Account &amp; college</h2>
  <div class="form-grid">
      <div class="field"><span class="label">Username</span><div class="value"><?php echo e($username); ?></div></div>
      <div class="field"><span class="label">Student number</span><div class="value"><?php echo e($snum); ?></div></div>
      <div class="field"><span class="label">Course</span><div class="value"><?php echo e(strtoupper($course)); ?></div></div>
      <div class="field"><span class="label">Section / year level</span><div class="value"><?php echo e($yrlvlsec); ?></div></div>

  </div>
</div>

<div class="card">
  <h2>Personal details</h2>
  <div class="form-grid">
      <div class="field"><span class="label">First name</span><div class="value"><?php echo e($fname); ?></div></div>
      <div class="field"><span class="label">Middle initial</span><div class="value"><?php echo e($minitial); ?></div></div>
      <div class="field"><span class="label">Last name</span><div class="value"><?php echo e($lname); ?></div></div>
      <div class="field"><span class="label">Civil status</span><div class="value"><?php echo e($civilstatus); ?></div></div>
      <div class="field"><span class="label">Gender</span><div class="value"><?php echo e($gender); ?></div></div>
      <div class="field"><span class="label">Birth date</span><div class="value"><?php echo e($bdate); ?></div></div>
      <div class="field"><span class="label">Birth place</span><div class="value"><?php echo e($bplace); ?></div></div>
      <div class="field"><span class="label">Contact number</span><div class="value"><?php echo e($cnum); ?></div></div>
      <div class="field"><span class="label">Email address</span><div class="value"><?php echo e($email); ?></div></div>
    <div class="field full"><span class="label">Address</span><div class="value"><?php echo e($address); ?></div></div>
  </div>
</div>

<div class="card">
  <h2>Family</h2>
  <div class="form-grid">
      <div class="field"><span class="label">Father's name</span><div class="value"><?php echo e($fathername); ?></div></div>
      <div class="field"><span class="label">Mother's name</span><div class="value"><?php echo e($mothername); ?></div></div>
      <div class="field"><span class="label">Guardian's name</span><div class="value"><?php echo e($guardianname); ?></div></div>

  </div>
</div>

<div class="card">
  <h2>Educational background</h2>
  <div class="form-grid">
      <div class="field"><span class="label">Elementary school</span><div class="value"><?php echo e($elemschool); ?></div></div>
      <div class="field"><span class="label">Year graduated</span><div class="value"><?php echo e($yrelem); ?></div></div>
      <div class="field"><span class="label">High school</span><div class="value"><?php echo e($hsschool); ?></div></div>
      <div class="field"><span class="label">Year graduated</span><div class="value"><?php echo e($yrgradhs); ?></div></div>
      <div class="field"><span class="label">School last attended</span><div class="value"><?php echo e($lastschool); ?></div></div>
      <div class="field"><span class="label">Year graduated</span><div class="value"><?php echo e($yrlast); ?></div></div>

    <div class="field full"><span class="label">School address</span><div class="value"><?php echo e($gradaddresslast); ?></div></div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
