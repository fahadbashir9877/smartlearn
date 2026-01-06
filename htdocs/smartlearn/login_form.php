<style>
	.jGrowl .test{
    background-color: #e83e8c !important;
}
</style>
						<script>
						jQuery(document).ready(function(){  //make a function available after the document is loaded
						jQuery("#login_form1").submit(function(e){  //getting login form info
								e.preventDefault();  //to stop the default action of selected element to occur.
								var formData = jQuery(this).serialize(); //to create string of form data
								$.ajax({   //sending request to url given below
									type: "POST",
									url: "login.php", //recieves the request
									data: formData,
									success: function(html){ //A callback function that is executed if the request succeeds.
																//it takes as an argument the returned data.
																//html is the type of data expected from the server.
									if(html=='true')     //for teacher index
									{
									//jQuery plugin- raises unobtrusive(alert) msgs within the browser
									$.jGrowl("Welcome to Sizin Learning System", { header: 'Access Granted', theme: 'test' });
									var delay = 1000; //time duration for msg display
										setTimeout(function(){ window.location = 'dasboard_teacher.php'  }, delay);//direct to next page  
									}else if (html == 'true_student'){  //for student
										$.jGrowl("Welcome to Sizin Learning System", { header: 'Access Granted', theme: 'test' });
									var delay = 1000;
										setTimeout(function(){ window.location = 'dashboard_student.php'  }, delay);  
									}
									else if(html=='true_admin')  //for admin
										{
										$.jGrowl("Welcome Sizin Learning System", { header: 'Access Granted', theme: 'test' });
										var delay = 2000;
											setTimeout(function(){ window.location = 'admin/dashboard.php'  }, delay);  
										}
										else if(html=='true_parent')  //for parent
										{
										$.jGrowl("Welcome Sizin Learning System", { header: 'Access Granted', theme: 'test' });
										var delay = 2000;
											setTimeout(function(){ window.location = 'dashboard_parent.php'  }, delay);  
										}	
									else
									{
									$.jGrowl("Please Check your username and Password", { header: 'Login Failed', theme: 'test' });
									}
									}
								});
								return false;
							});
						});
						</script>
