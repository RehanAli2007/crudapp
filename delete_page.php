<?php include 'database.php';

if(isset($_GET['id'])){
	$id=$_GET['id'];

	$query="DELETE FROM crud_table WHERE `id`='$id'";
	$result=mysqli_query($conn,$query);
	if(!$result){
		die("query failed");
	}
	else{
		header("location:home.php?delete_msg=record has been succefully delete");
		exit();
	}
}
?>
<?php
/*exlpanation imp
delete.php?id=... → Jab user "Delete" kare to usi id ke record ko delete kar sake.

onclick="return confirm(...)" → Delete se pehle confirmation box show hota hai.

✅ Step 3: delete.php file banao
Create a new file named delete.php and paste this code:

php
Copy
Edit
<?php
include 'database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM crud_table WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: home.php?insertdata_msg=Record deleted successfully.");
        exit();
    } else {
        echo "Failed to delete record.";
    }
} else {
    echo "Invalid ID.";
}
?>
🔍 Explanation:
$_GET['id'] → URL se id get karta hai.

SQL delete query → Us id ka record delete karta hai.

Success par redirect karta hai home.php par.


*/

?>