<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>




  									<table cellpadding="0" cellspacing="0" border="0" class="table" id="example">
									
									
										<thead>
										    <tr>
                                    
                                    <th>Class</th>
                                    <th>id</th>
                                   
                                    
                                </tr>
										</thead>
										
                                        <?php
$class_query = mysqli_query($conn,"select * from class LEFT JOIN teacher_class ON class.class_id=teacher_class.class_id
LEFT JOIN e_diary ON e_diary.teacher_class_id = teacher_class.teacher_class_id where class.class_id= e_diary.teacher_class_id ")or die(mysqli_error());

$count = mysqli_num_rows($class_query);
echo $count;
while ($row1 = mysqli_fetch_array($class_query)) 
    {   
         $class_name = $row1['class_name']; 
         $class_id = $row1['class_id'];     
?>
                                        <tr>
										
                                    <td><?php echo $class_name ?></td>
                                    <td><?php echo $class_id ?></td>
                                    
                               
									
									
                               </tr>
                               <?php  } ?>
                               </table>