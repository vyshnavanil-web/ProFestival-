<?php 
include_once('header.php');
?>
<!-- Contact Start -->
<div class="container-fluid contact py-6 wow bounceInUp" data-wow-delay="0.1s">
<div class="container">
                <div class="p-5 bg-light rounded contact-form">
                    <div class="row g-4">
                        <div class="col-12">
                            <small class="d-inline-block fw-bold text-dark text-uppercase bg-light border border-primary rounded-pill px-4 py-1 mb-3"><a href="admin/admin_login.php">Click for Admin Login</a></small>
                            <h1 class="display-5 mb-0">Contact Us For Book Program!</h1>
                        </div>
                        <div class="col-md-6 col-lg-7">
                            
                            <form action="" method="post">
                            <select class="w-100 form-control p-3 mb-4 border-primary bg-light"  name="role" id="role" class="input" required="">
                                            <option value="">--Select--</option>
                                            <option value="1">Program Manager</option>
                                            <option value="2">Public User</option>
                                            </select>
                                <input type="text" name="name" class="w-100 form-control p-3 mb-4 border-primary bg-light" placeholder="Name">
                                <input type="phone" name="phone" class="w-100 form-control p-3 mb-4 border-primary bg-light" minlength="10" maxlength="10" placeholder="Phone number">
                                <textarea name="address" class="w-100 form-control p-3 mb-4 border-primary bg-light" placeholder="Address"></textarea>
                                <input type="text" name="uname" class="w-100 form-control p-3 mb-4 border-primary bg-light" placeholder="User Name">
                                <input type="password" name="password" class="w-100 form-control p-3 mb-4 border-primary bg-light" placeholder="Enter Your Password">
                                <button name="submit" class="w-100 btn btn-primary form-control p-3 border-primary bg-primary rounded-pill" type="submit">Submit Now</button><br/>
                                <a href="login.php" style="background-color:azure;color:#000;" class="w-100 btn btn-success form-control p-3 border-primary rounded-pill">SignIn</a>
                            </form>
                        </div>
                        <div class="col-md-6 col-lg-5">
                            <div>
                                <div class="d-inline-flex w-100 border border-primary p-4 rounded mb-4">
                                    
                                    <div class="">
                                    <img class="img-fluid rounded w-100" src="img/fireworks.jpg" alt="">
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

   </section>



</div>
</div>


<?php 
//session_start();
include('connection.php');

if(isset($_POST['submit']))
{
$role=$_POST['role'];
$name      = $_POST['name'];
$username  = $_POST['uname'];
$password  = $_POST['password'];
//$email     = $_POST['email'];
$phone     = $_POST['phone'];
//$location     = $_POST['location'];
$address     = $_POST['address'];

  if($role==1)
  {
    echo "hiiiiiii";
   echo $sql="insert into pmanager_tb(name,phone,address,username,password)values('$name',
    '$phone','$address','$username ','$password')";
    if(!mysqli_query($conn, $sql))
    {
        echo "errorrrrrr";
        echo "Error".mysqli_error($conn);
        print"<script type=\"text/javascript\">";
        print "alert('The Manager details are not added')";
        print"</script>";
    } 
    else
    {
        echo "<script> alert('Program manager details added  Successfully :) Approved Public Manager can Login'); window.location='login.php'; </script>";
    }
  }
  else
  {
    $sql="insert into user_tb(name,phone,address,username,password,status)values('$name','$phone','$address','$username ','$password',1)";
    if(!mysqli_query($conn, $sql))
    {
        echo "errorrrrrr";
        echo "Error".mysqli_error($conn);
        print"<script type=\"text/javascript\">";
        print "alert('The users details are not added')";
        print"</script>";
    }
    else
    {
        echo "<script> alert('Users details added Successfully :) Approved Users can login'); window.location='login.php'; </script>";
    }
  }
}
?>






<?php 
include_once('footer.php');
?>