  <div class="navbar navbar-fixed-top navbar-inverse" >
            <div class="navbar-inner" style="background-image: linear-gradient( 
127deg
, #a759d1 0%, #8261ee 91%) !important ;border: white;">
                <div class="container-fluid" style="background-image: linear-gradient( 
127deg
, #a759d1 0%, #8261ee 91%) !important ;font-family:'Raleway',sans-serif !important; color:black">
                    <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse"> <span class="icon-bar"></span>
                     <span class="icon-bar"></span>
                     <span class="icon-bar"></span>
                    </a>
                    <!-- <span class="brand" href="#">Sizin Learning ADMIN Panel</span> -->
                    <div class="nav-collapse collapse">
                        <ul class="nav pull-right">
						<?php $query= mysqli_query($conn,"select * from users where user_id = '$session_id'")or die(mysqli_error());
								$row = mysqli_fetch_array($query);
						?>
                            <li class="dropdown " >
                                <a  style="color: white !important; background:none;" href="#" role="button" class="dropdown-toggle" data-toggle="dropdown"> <i class="icon-user icon-large"></i><?php echo $row['firstname']." ".$row['lastname'];  ?> <i class="caret" style="border-top-color: white !important"></i>

                                </a>
                                <ul class="dropdown-menu" styel="background : white !important;">
                                    <li>
                                        <a tabindex="-1" href="change_password_admin.php">Change password</a>
                                    </li>
                                    <li class="divider"></li>
                                    <li>
                                        <a tabindex="-1" href="../index.php"><i class="icon-signout"></i>&nbsp;Logout</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <!--/.nav-collapse -->
                </div>
            </div>
        </div>