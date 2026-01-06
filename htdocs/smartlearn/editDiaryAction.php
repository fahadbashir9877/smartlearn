<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
   
   <?php
   $class_id = $_POST['class_id']; //id to which diary is sent
   $esubjname=$_POST["subjectName"];  //took data from DB and store them temporary in var to have them on form
   $etopic=$_POST["topic"];
   $edescription=$_POST["description"];
   $etaskType=$_POST["taskType"];
   $estartPage=$_POST["startPage"];
   $eendPage=$_POST["endPage"];
   $efiles=$_POST["name"];
   $econtent=$_POST["content"];
   $edeadline=$_POST["deadline"];
   $eteacher_id=$session_id;
   $eteacher_class_id=$class_id;
   $eparent_id='1';

  
  $sql='UPDATE e_diary SET subjectName=?,topic=?,description=?,tastType=?,startPage=?,endPage=?,uploaded_file=?,content=?,deadline=?
  ,teacher_id=?,teacher_class_id=?,parent_id=? WHERE diary_id=?';  //query to set values in field names
        
            $stmt=$conn->prepare($sql);            //sql statement prepared, $stmt instance used for further use
        if ($stmt==false){
            trigger_error('Wrong Sql '.$sql.'ERROR'.$conn->error);                   //check the execution of above stmt
        }
        $stmt->bind_param('issssiisssiii',
        $esubjname,
        $etopic,
        $edescription,
        $etaskType,
        $estartPage,
        $eendPage,
        $efiles,
        $econtent,
        $edeadline,
        $eteacher_id,
        $eteacher_class_id,
        $eparent_id);             //bind parameters
                
                $stmt->execute();                           //execute statmeent;
                $stmt->close();                               //close stmt
                $conn->close();                                //close connection;
                header('location:diary_teacher.php?status=PU');   //locate it to manage page , status to show Account Created or not
                ?>
    