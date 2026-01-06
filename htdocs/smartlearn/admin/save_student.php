<?php
include('dbcon.php');
        
               $un = $_POST['un'];
               $fn = $_POST['fn'];
               $ln = $_POST['ln'];
               $class_id = $_POST['class_id'];

        $query= mysqli_query($conn,"insert into student (username,firstname,lastname,location,class_id,status)
		values ('$un','$fn','$ln','uploads/NO-IMAGE-AVAILABLE.jpg','$class_id','un')                                    
		") or die(mysqli_error()); 

        $query2 = mysqli_query($conn,"select * from users where user_id = '$session_id' ")or die(mysqli_error());

        $row = mysqli_fetch_array($query2);
        $fn2= $row['firstname']; 
        $ln2= $row['lastname']; 

mysqli_query($conn,"insert into activity_log (date,username,firstname, lastname,action) values(NOW(),'$user_username','$fn2','$ln2
','Added student $un')")or die(mysqli_error());?>
