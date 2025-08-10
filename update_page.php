<?php include 'header.php';?>
<?php include 'database.php';?>
<?php
if(isset($_GET['id'])){
	$id=$_GET['id'];
}

$sql="SELECT *FROM `crud_table` WHERE `id`='$id'";
$result=mysqli_query($conn,$sql);
if(!$result){
	die("query failed".mysqli_error());
}
else{
	$row=mysqli_fetch_assoc($result);
  /*print_r($row);*/
}

?>

<?php
if(isset($_POST['update_btn'])){
  if(isset($_GET['id_new'])){
  $idnew=$_GET['id_new'];
}
$studentname=$_POST['student_name'];
$fathername=$_POST['father_name'];
$age=$_POST['Age'];
$sql="UPDATE `crud_table` set  `student_name`='$studentname',`father_name`='$fathername', `age`='$age' WHERE `id`='$idnew'";
$result=mysqli_query($conn,$sql);
if(!$result){
  die("query faid".mysqli_error());
}
else{
  header("location:home.php?update_msg=Your data has been successfully updated");
  exit();
}
}

?>

<form action="update_page.php?id_new=<?php echo $id;?>" method="post">
  <div class="mb-3">
    <label for="studentName" class="form-label">Student Name</label>
    <input type="text" class="form-control"  name="student_name" value="<?php echo $row['student_name'];?>" >
  </div>
  <div class="mb-3">
    <label for="fatherName" class="form-label">Father Name</label>
    <input type="text" class="form-control"  name="father_name" value="<?php echo $row['father_name'];?>" >
  </div>
<div class="mb-3">
    <label for="age" class="form-label">Age</label>
    <input type="text" class="form-control"  name="Age" value="<?php echo $row['age'];?>">
  </div>
  <div class="modal-footer">
          <input type="submit" class="btn btn-primary" name="update_btn" value="update" >
        </div>

      </form>  