
<?php
include('admin/dbcon.php');
if (isset($_POST['delete_diary'])){
$id=$_POST['selector'];
$N = count($id);
for($i=0; $i < $N; $i++)
{
	$result = mysqli_query($conn,"DELETE FROM e_diary where diary_id='$id[$i]'");
}
header("location: diary_teacher.php");
}
?>