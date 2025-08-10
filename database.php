<?php
$conn=mysqli_connect("localhost","root","","crud_app");
if (!$conn) {
	die("connection failed");
}
else{
	
}
/*form validation*/
if(isset($_POST['submit'])){
$studentname=$_POST['student_name'];
$fathername=$_POST['father_name'];
$age=$_POST['Age'];
if(empty($studentname) || ctype_space($studentname)){
	header("location:home.php ?message=Student Name is empty");
	exit();
}
elseif (strlen($studentname)<=2){
	header("location:home.php ?name_short_message=Name is too short");
	exit();
}
elseif (!preg_match("/[a-zA-Z]/",$studentname)){
	header("location:home.php?sname_validation_message=Student name is not valid");
	exit();
}
if(empty($fathername) || ctype_space($fathername)){
	header("location:home.php ?fname_message= father name is empty");
	exit();
}
elseif (!preg_match("/[a-zA-Z]/", $fathername)){
	header("location:home.php?fname_validation_message=Father Name is not valid");
	exit();
}
if(empty($age) || ctype_space($age)){
	header("location:home.php?age_message=age field is empty");
	exit();
}
elseif(!preg_match("/[0-9]/",$age)){
	header("location:home.php?age_validation_message=Age is not valid");
	exit();
}
else{
	$query="INSERT INTO crud_table(student_name,father_name,age)
	values('$studentname','$fathername','$age')";
}
$result=mysqli_query($conn,$query);
if(!$result){
die("query failed");
}
else{
	header("location:home.php?insertdata_msg=your data have been successfully added");
	exit();
}
}
?>



<?php
/*   explanation of this part
1. $_GET['insertdata_msg'] kya hai?
$_GET ek PHP superglobal array hai jo URL ke query parameters ko access karta hai. Agar tumhara URL kuch aisa ho:

arduino
Copy
Edit
http://localhost/project/index.php?insertdata_msg=Data+Inserted+Successfully
Toh $_GET['insertdata_msg'] ki value hogi: "Data Inserted Successfully"

2. isset($_GET['insertdata_msg'])
Iska matlab hai: "Check karo ki insertdata_msg naam ka parameter URL me maujood hai ya nahi."

Agar hai, toh true return karega aur echo wala code chalega.

3. echo "<h6>".$_GET['insertdata_msg']."</h6>";
Agar insertdata_msg parameter hai, toh uska message <h6> HTML tag ke andar print hoga. Jaise:

html
Copy
Edit
<h6>Data Inserted Successfully</h6>
4. Use ka maksad
Ye technique web applications me common hai, jaise jab:

Tum koi form submit karte ho (insert/update/delete)

Server ek success ya error message ke saath user ko redirect karta hai

Ye message URL me query string ke zariye bheja jata hai

Fir ye message webpage par display kar diya jata hai

Example:
php
Copy
Edit
header("Location: index.php?insertdata_msg=Data Inserted Successfully");
Iske baad next page (index.php) me woh message upar wale code se display ho jata hai.


*/
?>