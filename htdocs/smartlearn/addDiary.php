<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_teacher.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,300,400,500,700,900" rel="stylesheet">

    <title>Upload diary </title>

<!-- <script  type="text/javascript" src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'> //online icons -->
  
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>  <!--addjQuery-->
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script><!--add Tinymce link-->
  <script>
  tinymce.init({
    selector: '#myTextarea',
    width: 600,
    height: 300
});
</script>

  <script>  
        $(document).ready(function(){  
            $("#select1").change(function(){
                $(this).find("option:selected").each(function(){
                    var optionValue = $(this).attr("value");
                    if(optionValue){
                        $(".box").not("." + optionValue).hide();
                        $("." + optionValue).show();
                    } else{
                        $(".box").hide();
                    }
                });
            }).change();
        });

        $(document).ready(function(){
            $("#select2").change(function(){
                $(this).find("option:selected").each(function(){
                    var optionValue = $(this).attr("value");
                    if(optionValue){
                        $(".box2").not("." + optionValue).hide();
                        $("." + optionValue).show();
                    } else{
                        $(".box2").hide();
                    }
                });
            }).change();
        });
    </script> <!-- hiding and unhiding divs of dropdown closed -->

    <style>
    .box{    /* to hide the divs */
        display: none;  
    }
    .box2{   
        display: none;  
    }

    </style>

    <!-- Additional CSS Files -->

    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-softy-pinko.css">
</head>
<body style="background-color:#dfdffb ; font-family:raleway,sans-serif!important; background-image: url(assets/images/work-process-bg.png);">
        <!-- ***** Contact Us Start ***** -->
        <section class="section colored" id="contact-us">
            <div class="container">
                <!-- ***** Section Title Start ***** -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="center-heading">
                            <h2 class="section-title">Upload Diary</h2>
                        </div>
                    </div>
                </div>
                <!-- ***** Section Title End ***** -->
    
                <div class="row" >
                <div class="col-lg-5 col-md-12 col-sm-12 align-self-right" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s" style="margin-top: 40px;" >
            <img src="assets/images/pngitem1.png" class="rounded img-fluid d-block mx-auto" alt="App" style="width:40%; float:right; margin-top:2px">
        </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 align-self-center mobile-top-fix">
                    <!-- ***** Contact Form Start ***** -->
                    <div class="col-lg-8 col-md-6 col-sm-12"  style="float:right; margin-top:5px">
                        <div class="contact-form">
                            
                            <form method="POST" action="diaryAction.php" id="contact" enctype="multipart/form-data" >

                              <div class="right" class="row">
    
                                <div class="col-md-12">
                                <select name="class_id" placeholder="Class" style="color: #777;
                                            font-size: 14px;
                                            border: 1px solid #eee;
                                            width: 100%;
                                            height: 50px;
                                            outline: none;
                                            padding-left: 20px;
                                            padding-right: 20px;
                                            appearance: none;
                                            margin-bottom: 30px;
                                            border-radius: 25px;"> required>
                                     <!-- <datalist id="class"> -->
                                     <option>Class</option>
                                     <?php
                                     $query = mysqli_query($conn,"select * from class order by class_id");
											while($row = mysqli_fetch_array($query)){
											
											?>
                                            <!-- class id to which diary is to be sent -->
                                            <!-- <input type="hidden" name="class_id" value="<?php echo $row['class_id']; ?>"> -->
											<option value="<?php echo $row['class_id']; ?>"><?php echo $row['class_name']; ?></option>
											<?php
                                        }?>
                                            </select>

                                <input list="subjectName" name="subjectName" placeholder="Subject" required>
                                     <datalist id="subjectName">
                                     <option></option>
                                     <?php
                                     $query = mysqli_query($conn,"select * from subject order by subject_code");
											while($row = mysqli_fetch_array($query)){
											
											?>
                                            <input type="hidden" value="<?php echo $row['subject_id']; ?>">
											<option value="<?php echo $row['subject_code']; ?>"></option>
											<?php } ?>
                                    </datalist>
                                 
                                    <input type="text" class="form-control"  name="topic" placeholder="Book" required > 
                                    <input type="text" class="form-control"  name="description" placeholder="Description" required>
                                    <!-- <input type="text" list="TopicName" class="form-control" onchange='CheckColors(this.value);' name="Tasktype" placeholder="Task Type" required> -->
                                    
                                    <!-- <datalist id="TopicName">
                                      <option value="Writing">
                                      <option value="Reading">
                                      <option value="Quiz">
                                    <option value="Annoucment">
                                    </datalist> -->

                                    <select name="taskType" id="select1" class="form-control" 
                                    style="color: #777;
                                            font-size: 14px;
                                            border: 1px solid #eee;
                                            width: 100%;
                                            height: 50px;
                                            outline: none;
                                            padding-left: 20px;
                                            padding-right: 20px;
                                            appearance: none;
                                            margin-bottom: 30px;
                                            border-radius: 25px;">
                                    <option>Task Type</option>
                                    <option value="Writing">Writing</option>
                                    <option value="Reading">Reading</option>
                                    <option value="Announcement">Announcement</option> 
                                    </select>
                                <div class="Writing box">
                                    <br>
                                    <input type="number" placeholder="Page No. " style="width:120px"  name="startPage" min="1" max="100" style='display:block;' >
                                    to   
                                    <input type="number" placeholder="Page No. " style="width:120px"  name="endPage" min="1" max="100" style='display:none;' >
                                </div>
                                
                                <div class="Reading box">
                                <select id="select2" style="color: #777;
                                            font-size: 14px;
                                            border: 1px solid #eee;
                                            width: 100%;
                                            height: 50px;
                                            outline: none;
                                            padding-left: 20px;
                                            padding-right: 20px;
                                            appearance: none;
                                            margin-bottom: 30px;
                                            border-radius: 25px;"   class="form-control">
                                <option >Insert</option>
                                    <option value="Page">Page No</option>
                                    <option value="Create">Create</option>
                                    <option value="File">Insert file</option>
                                    <!-- <option value="blue">Announcement</option>  -->
                                    </select>
                                    <div class="Page box2">
                                    <input type="number" placeholder="Page No. " style="width:120px"  name="startPage" min="1" max="100" style='display:block;' >
                                    to   
                                    <input type="number" placeholder="Page No. " style="width:120px"  name="endPage" min="1" max="100" style='display:none;' >
                                    </div>
                                    <div class="Create box2">
									    <textarea name="content" id="froala-editor"></textarea>
                                    </div>
                                    <!-- <div class="green b">You have selected <strong>green option</strong> so i am here</div> -->
                                    <div class="File box2"><input type="file" id="assignment" name="uploaded_file" ></div>
                                </div>
                                

                                <!-- <input type="number" placeholder="Page No. " style="width:120px"  name="startPage" min="1" max="100" style='display:block;' >
                                <input type="number" placeholder="Page No. " style="width:120px"  name="endPage" min="1" max="100" style='display:none;' > -->
                                <input type="datetime-local" class="form-control"  name="deadline" placeholder="Enter due date" required >
                                <!-- <button  class="btn btn-success"><i class="icon-envelope-alt"></i> Save </button> -->
                                    <input type="submit" name="save" value="Save" id="form-submit" style="font-size: 13px;
                                                            border-radius: 25px;
                                                            width:18%; margin-left:40%;
                                                            padding: 12px 20px;
                                                            background-color: rgb(155, 122, 161);
                                                            text-transform: uppercase;
                                                            color: rgb(100, 9, 93);
                                                            letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
                                                            outline: 0; color:white;" >
                                    
                                   <!-- <a href ="uploadedAssignment_Teacher.html" button  name= "submit" type="submit" id="form-submit" class="main-button" >Upload</button></a> -->
                                 
                                </div>
                              </div>
                            </form>
                        </div>
                    </div>
                    <!-- ***** Contact Form End ***** -->
                </div>
            
            </div>
        </section>
        <!-- ***** Contact Us End ***** --> 

        <!-- <script>
			jQuery(document).ready(function(){
			jQuery("#contact").submit(function(e){
					e.preventDefault();
					var formData = jQuery(this).serialize();
					$.ajax({
						type: "POST",
						url: "diaryAction.php",
						data: formData,
						success: function(html){
						
						$.jGrowl("Diary Added", { header: 'Diary added' });
						var delay = 2000;
							setTimeout(function(){ window.location = 'diary.php'  }, delay);  
						
						
						}
						
					});
					return false;
				});
			});
			</script> -->





    
    <!-- ***** Footer Start ***** -->
    <?php include('footer.php'); ?>
    <?php include('script.php'); ?>
    
    <!-- jQuery -->
    <script src="assets/js/jquery-2.1.0.min.js"></script>

    <!-- Bootstrap -->
    <script src="assets/js/popper.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Plugins -->
    <script src="assets/js/scrollreveal.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/imgfix.min.js"></script> 
    
    <!-- Global Init -->
    <script src="assets/js/custom.js"></script>

  </body>
</html>