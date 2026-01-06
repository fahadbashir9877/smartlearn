<?php

include('session.php');
//Include database connection details
require("opener_db.php");
$conn= $connector->DbConnector();
$assignment_id  = $_POST['id'];
$name  = $_POST['name'];
$get_id = $_POST['get_id'];
$post_id = $_POST['id'];
$filedesc = $_POST['desc'];

$input_name = basename($_FILES['uploaded_file']['name']); //insert uploaded file to variable
            // the physical file on a temporary uploads directory on the server
            $file = $_FILES['uploaded_file']['tmp_name']; //set temp name for file to save it on upload folder
            $destination = 'admin/uploads/' . $input_name; // destination of the file on the server
            $name_notification  = 'Submit Assignment file name'." ".'<b>'.$name.'</b>'; 
            $extension = pathinfo($input_name, PATHINFO_EXTENSION); // get the file extension
            move_uploaded_file($file, $destination); //move file to uploads folder
            
        

                if(isset($_POST["Upload"]) )
                {
                    $qry2 = ("INSERT INTO student_assignment (fdesc,floc,assignment_fdatein,fname,assignment_id,student_id) VALUES ('$filedesc','$destination',NOW(),'$name','$assignment_id','$session_id')")or die(mysqli_error());
                    mysqli_query($conn,"insert into teacher_notification (teacher_class_id,notification,date_of_notification,link,student_id,assignment_id) value('$get_id','$name_notification',NOW(),'view_submit_assignment.php','$session_id','$assignment_id')")or die(mysqli_error());
                   //$result = @mysqli_query($conn,$qry);
                    $result2 = $connector->query($qry2);
                }
                    ?>
                    <script>
   window.location = 'submit_assignment.php<?php echo '?id='.$get_id.'&'.'post_id='.$post_id; ?>';

//    header('Location:teacherDashboard.php?id=$_SESSION["subject_id"]');
   </script>
   












