<?php
session_start(); // ✅ Start session at the top before anything else
include('connection.php');
include_once('header.php');
?>

<!-- Contact Start -->
<div class="container-fluid contact py-6 wow bounceInUp" data-wow-delay="0.1s">
    <div class="container">
        <div class="container">
            <div class="p-5 bg-light rounded contact-form">
                <div class="row g-4">
                    <div class="col-12">
                        <small class="d-inline-block fw-bold text-dark text-uppercase bg-light border border-primary rounded-pill px-4 py-1 mb-3">
                            <a href="admin/admin_login.php">Click for Admin Login</a>
                        </small>
                        <h1 class="display-5 mb-0">Login For Book Program!</h1>
                    </div>
                    <div class="col-md-6 col-lg-7">
                        <form action="" method="post">
                            <select class="w-100 form-control p-3 mb-4 border-primary bg-light" name="role" required="">
                                <option value="">--Select--</option>
                                <option value="1">Program Manager</option>
                                <option value="2">Public User</option>
                            </select>
                            <input type="text" name="uname" class="w-100 form-control p-3 mb-4 border-primary bg-light" placeholder="User Name" required>
                            <input type="password" name="password" class="w-100 form-control p-3 mb-4 border-primary bg-light" placeholder="Enter Your Password" required>
                            <button name="login" class="w-100 btn btn-primary form-control p-3 border-primary bg-primary rounded-pill" type="submit">Submit Now</button>
                            <br/>
                            <a href="signup.php" style="background-color:azure;color:#000;" class="w-100 btn btn-success form-control p-3 border-primary rounded-pill">SignUp</a>
                        </form>
                    </div>
                    <div class="col-md-6 col-lg-5">
                        <div>
                            <div class="d-inline-flex w-100 border border-primary p-4 rounded mb-4">
                                <div class="">
                                    <img class="img-fluid rounded w-100" src="img/fire.jpeg" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST['login'])) {
    $role = $_POST['role'];
    $username = mysqli_real_escape_string($conn, $_POST['uname']); // ✅ Prevent SQL injection
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if (!empty($username) && !empty($password)) {
        if ($role == 1) { // Program Manager Login
            $query = "SELECT * FROM `pmanager_tb` WHERE `username`='$username' AND `password`='$password' AND `status`='1'";
            $result = mysqli_query($conn, $query);

            if ($row = mysqli_fetch_assoc($result)) { // ✅ Fetch user data correctly
                $_SESSION['user'] = $row['username']; // ✅ Use DB value
                $_SESSION['name'] = $row['name'];
                $_SESSION['pm_id'] = $row['pm_id'];

                echo "<script> 
                        alert('Program manager Logged in Successfully'); 
                        window.location='Manager/pm_dash.php?pm_id={$_SESSION['pm_id']}&user={$_SESSION['user']}'; 
                      </script>";
            } else {
                echo "<script>alert('Invalid username or password, or your account is not yet approved.'); window.location='login.php';</script>";
            }
        } elseif ($role == 2) { // Public User Login
            $query = "SELECT * FROM `user_tb` WHERE `username`='$username' AND `password`='$password' AND `status`='1'";
            $result = mysqli_query($conn, $query);

            if ($row = mysqli_fetch_assoc($result)) {
                $_SESSION['user'] = $row['username'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['user_id'] = $row['user_id'];
                echo "adddddddddddddddddddddddddddddddddddddddddddd";
                if(isset($_SESSION['user']))
                {
                echo "<script> 
                        alert('Public user Logged in Successfully'); 
                        window.location='User/user_dash.php?user_id={$_SESSION['user_id']}&user={$_SESSION['user']}';

                      </script>";}
                      else{
                        echo "nottt wrking...";
                    }
            } else {
                echo "<script>alert('Invalid username or password, or your account is not yet approved.'); window.location='login.php';</script>";
            }
        } else {
            echo "<script>alert('Please select a valid role'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('Please fill in all fields'); window.location='login.php';</script>";
    }
}

include_once('footer.php');
?>
