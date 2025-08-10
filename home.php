<?php include 'database.php';?>
<?php include 'header.php';?>
	<div class="box1">
<h2>All Student </h2>
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
      ADD STUDENTS
    </button>
      <!-- ✅ Modal -->
      <form action="database.php" method="post">
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">ADD STUDENTS</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
  <div class="mb-3">
    <label for="studentName" class="form-label">Student Name</label>
    <input type="text" class="form-control"  name="student_name" >
  </div>

  <div class="mb-3">
    <label for="fatherName" class="form-label">Father Name</label>
    <input type="text" class="form-control"  name="father_name" >
  </div>
<div class="mb-3">
    <label for="age" class="form-label">Age</label>
    <input type="text" class="form-control"  name="Age" >
  </div>


        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <input type="submit" class="btn btn-primary" name="submit" ></input>
        </div>

      </div>
    </div>
  </div>
</div>
</form>
<table class="table table-hover table-bordered table-striped">
	<tr>
		<th>id</th>
		<th>Student Name</th>
		<th>Father Name</th>
		<th>Age</th>
		<th>Update</th>
		<th>Delete</th>
		</tr>
	
<?php
$sql="SELECT *FROM `crud_table`";
$result=mysqli_query($conn,$sql);
if(!$result){
	die("query failed".mysqli_error());
}
else{
}
$sno=0;
	while($row=mysqli_fetch_assoc($result)) {
?>
<tr>
			<td><?php echo $sno=$sno+1;?></td>
			<td><?php echo $row ['student_name'];?></td>
			<td><?php echo $row ['father_name'];?></td>
			<td><?php echo $row ['age'];?></td>
			<td><a href="update_page.php?id=<?php echo $row['id'];?>" class="btn btn-success">Update</a></td>
			<td><a href="delete_page.php?id=<?php echo $row ['id'];?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this record?');">Delete</td>
		</tr>
		<?php

	}
?>		
	</table>
	<?php
	if(isset($_GET['message'])){
		echo "<h6 style='color:red; text-align:center;'>".$_GET['message']."</h6>";
	}
	?>
<?php
	if(isset($_GET['name_short_message'])){
		echo "<h6 style='color:red; text-align:center;'>".$_GET['name_short_message']."</h6>";
	}
	?>
<?php
	if(isset($_GET['sname_validation_message'])){
		echo "<h6 style='color:red; text-align:center;'>".$_GET['sname_validation_message']."</h6>";
	}
	?>
<?php
	if(isset($_GET['fname_message'])){
		echo "<h6 style='color:red; text-align:center;'>".$_GET['fname_message']."</h6>";
	}
?>
<?php
	if(isset($_GET['fname_validation_message'])){
		echo "<h6 style='color:red; text-align:center;'>".$_GET['fname_validation_message']."</h6>";
	}
	?>

<?php
	if(isset($_GET['age_message'])){
		echo "<h6 style='color:red; text-align:center;'>".$_GET['age_message']."</h6>";
	}
	?>
	<?php
	if(isset($_GET['age_validation_message'])){
		echo "<h6 style='color:red text-align:center;'>".$_GET['age_validation_message']."</h6>";
	}
	?>
	<?php
	if(isset($_GET['insertdata_msg']))
		echo "<h6 style='color: green; font-weight: bold; text-align: center; background-color: #ffe6e6;'>"
		.$_GET['insertdata_msg']."</h6>";
		?>
		<?php
		if(isset($_GET['delete_msg']))
			echo "<h6 style='color:red; text-align:center;'>".$_GET['delete_msg']."</h6>";
		?>
		<?php
		if(isset($_GET['update_msg']))
		echo "<h6 style='color:green; text-align:center;'>".$_GET['update_msg']."</h6>";

		?>


</div>
</body>
</html>