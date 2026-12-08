
<?php
//error_reporting(0);
//echo session_start();

//echo //session_save_path();
$conn=mysqli_connect("localhost","root","","profestival_db");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
else 
{
   // echo "connected";
}
 ?> 