<?php
	session_start();
include('logcheck.php');
	if(isset($_POST['register']))
	{
		include('includes/conn.php');
		
		$course=$_POST['course'];
		$stitle=$_POST['stitle'];
		$scode=$_POST['scode'];
		$sdescription=$_POST['cdescription'];
		$numunits=$_POST['numunits'];
		
		$sroom=$_POST['sroom'];
		$stime=$_POST['stime'];
		$sday=$_POST['sday'];
		$sinstructor=$_POST['sinstructor'];
		
		if(isset($_POST['islab']))
		{
			$islab=1;
		}
		else
		{
			$islab=0;
		}
	
		if(isset($_POST['istutorial']))
		{
			$istutorial=1;
		}
		else
		{
			$istutorial=0;
		}
		
		$insertquery=mysqli_query($conn, "INSERT INTO subjecttbl VALUES ('','$scode','$stitle','$numunits','$sroom','$stime','$sinstructor','$sday',$islab,$istutorial,'$sdescription','$course')");
		
		echo"<script>window.alert('Course added successfully')</script>";
		echo"<script>window.location='addnewsubj.php'</script>";
	}
	
	
?>
<?php
$role = 'admin';
$pageTitle = 'Add Course';
$activeNav = 'subjectreg.php';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div><h1>Add course</h1><p>Create a new course for enrollment.</p></div>
  <a class="btn btn-ghost" href="subjectreg.php">&larr; Back to list</a>
</div>

<form method="POST">
  <div class="card">
    <h2>Course details</h2>
    <div class="form-grid">
      <div class="field"><label for="course">Degree program <em>*</em></label>
        <select id="course" name="course"><option value="bsit">BSIT</option></select></div>
      <div class="field"><label for="scode">Course code <em>*</em></label>
        <input type="text" id="scode" name="scode" required maxlength="50"></div>
      <div class="field full"><label for="stitle">Course title <em>*</em></label>
        <input type="text" id="stitle" name="stitle" required></div>
      <div class="field"><label for="numunits">Number of units</label>
        <select id="numunits" name="numunits">
          <option value="1">1</option><option value="2">2</option><option value="3">3</option>
          <option value="4">4</option><option value="5">5</option><option value="6">6</option>
        </select></div>
      <div class="field full"><label for="cdescription">Description</label>
        <textarea id="cdescription" name="cdescription"></textarea></div>
    </div>
  </div>

  <div class="card">
    <h2>Schedule</h2>
    <div class="form-grid">
      <div class="field"><label for="sroom">Room <em>*</em></label>
        <input type="text" id="sroom" name="sroom" required></div>
      <div class="field"><label for="sday">Day <em>*</em></label>
        <input type="text" id="sday" name="sday" required></div>
      <div class="field"><label for="stime">Time <em>*</em></label>
        <input type="text" id="stime" name="stime" required></div>
      <div class="field"><label for="sinstructor">Instructor <em>*</em></label>
        <input type="text" id="sinstructor" name="sinstructor" required></div>
      <div class="field full">
        <div class="choices">
          <label><input type="checkbox" name="islab"> With lab</label>
          <label><input type="checkbox" name="istutorial"> With tutorial</label>
        </div>
      </div>
    </div>
  </div>

  <div class="form-actions-end">
    <input type="reset" name="clear" value="Clear" class="btn btn-ghost">
    <input type="submit" name="register" value="Add new course" class="btn btn-gold">
  </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
