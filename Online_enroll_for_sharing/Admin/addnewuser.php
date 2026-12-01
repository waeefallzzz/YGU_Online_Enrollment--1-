<?php
	session_start();
include('logcheck.php');
	if(isset($_POST['register']))
	{
		include('includes/conn.php');
		$username=$_POST['username'];
		$password=$_POST['password'];
		
		$course=$_POST['course'];
		$yrlvlsec=$_POST['yrlvlsec'];
		$snum=$_POST['snum'];
		
		$fname=$_POST['fname'];
		$minitial=$_POST['minitial'];
		$lname=$_POST['lname'];
		$fullname= $fname." ".$minitial." ".$lname;
		
		$gender=$_POST['gender'];
		$bdate=$_POST['bdate'];
		
		$address=$_POST['address'];
		$cnum=$_POST['cnumber'];
		$email=$_POST['email'];
		
		
		$fathername=$_POST['fathername'];
		$mothername=$_POST['mothername'];
		$guardianname=$_POST['guardianname'];
		
		$civilstatus=$_POST['cstatus'];
		$bplace=$_POST['bplace'];
		
		$elemschool=$_POST['elemschool'];
		$yrelem=$_POST['yrgradelem'];
		$hsschool=$_POST['hschool'];
		$yrgradhs=$_POST['yrgradhs'];
		$lastschool=$_POST['lastschool'];
		$yrlast=$_POST['yrlast'];
		$gradaddresslast=$_POST['address2'];
		
		
		$insertquery=mysqli_query($conn, "INSERT INTO usertbl VALUES ('','$username','$password','$fullname','student')");
		
		$gethighest=mysqli_query($conn, "SELECT * FROM usertbl ORDER BY ID DESC LIMIT 1");
		$check=mysqli_num_rows($gethighest);
			while($getid=mysqli_fetch_array($gethighest))
			{
				$insertstudent=mysqli_query($conn, "INSERT INTO studenttbl VALUES('','$getid[ID]','$snum','$fname','$minitial','$lname','$address','$cnum','$email','$bdate','$course','$yrlvlsec','$gender',
				'$fathername','$mothername','$guardianname','$bplace','$civilstatus','$elemschool','$yrelem','$hsschool','$yrgradhs',
				'$lastschool','$yrlast','$gradaddresslast')");
			}
			echo"<script>window.alert('Successfully Created new account $check')</script>";
			echo"<script>window.location='addnewuser.php'</script>";
	}
	
	
?>
<?php
$role = 'admin';
$pageTitle = 'Add User';
$activeNav = 'userreg.php';include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div><h1>Add user</h1><p>Create a student account and profile.</p></div>
  <a class="btn btn-ghost" href="userreg.php">&larr; Back to list</a>
</div>

<form method="POST">

  <div class="card">
    <h2>Account</h2>
    <div class="form-grid">
      <div class="field"><label for="username">Username <em>*</em></label>
        <input type="text" id="username" name="username" required maxlength="50"></div>
      <div class="field"><label for="password">Password <em>*</em></label>
        <input type="password" id="password" name="password" required maxlength="50"></div>
    </div>
  </div>

  <div class="card">
    <h2>College</h2>
    <div class="form-grid">
      <div class="field"><label for="snum">Student number <em>*</em></label>
        <input type="text" id="snum" name="snum" required maxlength="50"></div>
      <div class="field"><label for="course">Degree program <em>*</em></label>
        <select id="course" name="course">
          <option value="bsit">BSIT</option>
          <option value="bscs">BSCS</option>
        </select></div>
      <div class="field"><label for="yrlvlsec">Section / year level <em>*</em></label>
        <input type="text" id="yrlvlsec" name="yrlvlsec" required maxlength="50"></div>
    </div>
  </div>

  <div class="card">
    <h2>Personal details</h2>
    <div class="form-grid">
      <div class="field"><label for="fname">First name</label>
        <input type="text" id="fname" name="fname" maxlength="50"></div>
      <div class="field"><label for="minitial">Middle initial</label>
        <input type="text" id="minitial" name="minitial" maxlength="5"></div>
      <div class="field"><label for="lname">Last name</label>
        <input type="text" id="lname" name="lname" maxlength="50"></div>
      <div class="field"><label for="cstatus">Civil status</label>
        <select id="cstatus" name="cstatus">
          <option value="single">Single</option>
          <option value="married">Married</option>
          <option value="widow">Widow</option>
        </select></div>
      <div class="field"><span class="label">Gender</span>
        <div class="choices">
          <label><input type="radio" name="gender" value="male"> Male</label>
          <label><input type="radio" name="gender" value="female"> Female</label>
        </div></div>
      <div class="field"><label for="bdate">Birth date</label>
        <input type="date" id="bdate" name="bdate"></div>
      <div class="field"><label for="bplace">Birth place</label>
        <input type="text" id="bplace" name="bplace" maxlength="50"></div>
      <div class="field"><label for="cnumber">Contact number</label>
        <input type="text" id="cnumber" name="cnumber" maxlength="11"></div>
      <div class="field full"><label for="email">Email address</label>
        <input type="text" id="email" name="email"></div>
      <div class="field full"><label for="address">Address <em>*</em></label>
        <textarea id="address" name="address"></textarea></div>
    </div>
  </div>

  <div class="card">
    <h2>Family</h2>
    <div class="form-grid">
      <div class="field"><label for="fathername">Father's name</label>
        <input type="text" id="fathername" name="fathername" maxlength="50"></div>
      <div class="field"><label for="mothername">Mother's name</label>
        <input type="text" id="mothername" name="mothername" maxlength="50"></div>
      <div class="field"><label for="guardianname">Guardian's name</label>
        <input type="text" id="guardianname" name="guardianname" maxlength="50"></div>
    </div>
  </div>

  <div class="card">
    <h2>Educational background</h2>
    <div class="form-grid">
      <div class="field"><label for="elemschool">Elementary school</label>
        <input type="text" id="elemschool" name="elemschool"></div>
      <div class="field"><label for="yrgradelem">Year graduated</label>
        <select id="yrgradelem" name="yrgradelem"><?php
  for ($y = (int)date('Y'); $y >= 1990; $y--) { echo "<option value='$y'>$y</option>"; }
?></select></div>
      <div class="field"><label for="hschool">High school</label>
        <input type="text" id="hschool" name="hschool"></div>
      <div class="field"><label for="yrgradhs">Year graduated</label>
        <select id="yrgradhs" name="yrgradhs"><?php
  for ($y = (int)date('Y'); $y >= 1990; $y--) { echo "<option value='$y'>$y</option>"; }
?></select></div>
      <div class="field"><label for="lastschool">School last attended</label>
        <input type="text" id="lastschool" name="lastschool"></div>
      <div class="field"><label for="yrlast">Year graduated</label>
        <select id="yrlast" name="yrlast"><?php
  for ($y = (int)date('Y'); $y >= 1990; $y--) { echo "<option value='$y'>$y</option>"; }
?></select></div>
      <div class="field full"><label for="address2">School address</label>
        <textarea id="address2" name="address2"></textarea></div>
    </div>
  </div>

  <div class="form-actions-end">
    <input type="reset" name="clear" value="Clear" class="btn btn-ghost">
    <input type="submit" name="register" value="Add new user" class="btn btn-gold">
  </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
