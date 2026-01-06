<?php
include('admin/dbcon.php');
include('session.php');
$teacher_id = $_POST['teacher_id'];
$my_complaint = $_POST['my_complaint'];


$query = mysqli_query($conn,"select * from teacher where teacher_id = '$teacher_id'")or die(mysqli_error());
$row = mysqli_fetch_array($query);     //get id of teacher to which complaint is to be sent
$name = $row['firstname']." ".$row['lastname'];  //reciever name

$query1 = mysqli_query($conn,"select * from student where student_id = '$session_id'")or die(mysqli_error());
$row1 = mysqli_fetch_array($query1);  // get id 
$name1 = $row1['firstname']." ".$row1['lastname']; //sender name


mysqli_query($conn,"insert into complaint (receiver_id,content,date,sender_id,receiver_name,sender_name) values('$teacher_id','$my_complaint',NOW(),'$session_id','$name','$name1')")or die(mysqli_error());
mysqli_query($conn,"insert into complaint_sent (receiver_id,content,date,sender_id,receiver_name,sender_name) values('$teacher_id','$my_complaint',NOW(),'$session_id','$name','$name1')")or die(mysqli_error());
?>