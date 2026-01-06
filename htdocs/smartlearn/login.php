<?php
		include('admin/dbcon.php');
		session_start();
		$username = $_POST['username'];
		$password = $_POST['password'];
		/* student */
			$query = "SELECT * FROM student WHERE username='$username' AND password='$password'";
			$result = mysqli_query($conn,$query)or die(mysqli_error()); //execute above query
			$row = mysqli_fetch_array($result); //fetch rows from the database and store them as an array.
			$num_row = mysqli_num_rows($result); //return the number of rows present in the result set.
		/* teacher */
		$query_teacher = mysqli_query($conn,"SELECT * FROM teacher WHERE username='$username' AND password='$password'")or die(mysqli_error());
		$num_row_teacher = mysqli_num_rows($query_teacher);
		$row_teahcer = mysqli_fetch_array($query_teacher);

		// admin
		$query_admin = mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password'")or die(mysqli_error());
		$count = mysqli_num_rows($query_admin);
		$row_admin = mysqli_fetch_array($query_admin);

		// parent
		$query_parent = mysqli_query($conn,"SELECT * FROM parent WHERE username='$username' AND password='$password'")or die(mysqli_error());
		$count_parent = mysqli_num_rows($query_parent);
		$row_parent = mysqli_fetch_array($query_parent);

		//verification of credentials
		if( $num_row > 0 ) {   //if student row >0 means data exist
		$_SESSION['id']=$row['student_id'];  //get logged in student id into session
		echo 'true_student';
		mysqli_query($conn,"insert into user_log (username,login_date,user_id)values('$username',NOW(),".$row['student_id'].")")or die(mysqli_error());	
		}
		
		else if ($num_row_teacher > 0){   //if teacher row >0 means data exist
		$_SESSION['id']=$row_teahcer['teacher_id'];
		echo 'true';
		mysqli_query($conn,"insert into user_log (username,login_date,user_id)values('$username',NOW(),".$row_teahcer['teacher_id'].")")or die(mysqli_error());
		 }

		else if ($count > 0){  //if admin row >0 means data exist
			$_SESSION['id']=$row_admin['user_id'];
			echo 'true_admin';
			mysqli_query($conn,"insert into user_log (username,login_date,user_id)values('$username',NOW(),".$row_admin['user_id'].")")or die(mysqli_error());
		}	
		
		else if ($count_parent > 0){  //if parent row >0 means data exist
			$_SESSION['id']=$row_parent['parent_id'];
			echo 'true_parent';
			mysqli_query($conn,"insert into user_log (username,login_date,user_id)values('$username',NOW(),".$row_parent['parent_id'].")")or die(mysqli_error());
		}
		?>