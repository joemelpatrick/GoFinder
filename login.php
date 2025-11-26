<?php
include 'connect.php';

if(isset($_POST['SignUp'])){
  $fisrtName=$_POST['fName'];
  $lastName=$_POST['lName'];
  $email=$_POST['email'];
  $password=$_POST['password'];
  $password=md5($password);

   $checkEmail="SELECT * From users where email='$email";
   $result=$conn->query($checkEmail);
  if($result->num_rows0){
    echo "Email Address Already Exist !"; 
  }
  else{
    $insertQuery="INSERT INTO users(firstName,lastName,email,password)
                   VALUES('$firstName',$lastName',$email',$password)";

        if($conn->query($insertQuery)==TRUE){
          header("location: GO_Dashboard.php");
        }
        else{
          echo "Error:" .$conn->error;
        }
  }
}

if(isset($_POST['login'])){
  $email=$_POST['email'];
  $password=$_POST['password'];
  $password=md5($password);

  $sql="SELECT * FROM users WHERE email='$email' and password='$password'";
  $result=$conn->query($sql);
  if($result->num_>0);{
    session_start();
  $row=$result->fetch_assoc();
  $_SESSION['email']=row['email'];
  header("location: GO_Dashboard.php");
  exit();
  }
  else{
    echo "Not found, Incorrect email or Password"
  }
  

}
?>