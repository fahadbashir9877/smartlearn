<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>

<?php
$class_id = $_POST['class_id']; //id to which diary is sent
$_SESSION['class_name']= $_POST['class_name'];

            $subjectName=$_POST["subjectName"]; //taking 'name' from the form and insert in the variables
            $topic=$_POST["topic"];
            $description=$_POST["description"]; 
            if(!empty($_POST['taskType'])) {
                $taskType = $_POST['taskType'];
                echo 'You have chosen: ' . $taskType;
            }
             else {
        echo 'Please select the value.';
    }
    if(!empty($_POST['startPage'])) {
            $startPage=$_POST["startPage"];
            echo 'Start: ' . $startPage;
            }
            else{
            $startPage = "Null";
            }
            
            if(!empty($_POST['endPage'])) {
                $endPage=$_POST["endPage"];
                echo 'End: ' . $endPage;
                }
                else{
                $endPage = "Null";
                }

            if(!empty($_POST['content'])) {
                $content = $_POST['content'];
                echo 'You have chosen: ' . $content;
            }
             else {
                $content = "0";
        echo 'Null content entered.';
    }

    if(!empty(basename($_FILES['uploaded_file']['name']))) {
        $files=basename($_FILES['uploaded_file']['name']); //insert uploaded file to variable
        echo 'file entered';
    }
     else {
        $files = "0";
echo 'Null file entered.';
}

            
            $deadline=$_POST["deadline"];

            mysqli_query($conn,"insert into e_diary (subjectName,topic,description,taskType,startPage,endPage,uploaded_file,content,
            deadline,teacher_id,teacher_class_id,parent_id) values('$subjectName','$topic','$description','$taskType','$startPage','$endPage',
            '$files','$content','$deadline','$session_id','$class_id','1')")or die(mysqli_error($conn));

                   echo 'DONE.';                              //close connection;
                
   header('Location:diary_teacher.php');
                
           

             