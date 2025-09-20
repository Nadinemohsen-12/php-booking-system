<?php
session_start();
require_once 'dbconnection.php';
$conn = get_db_connect();
if(isset($_POST['register'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password= password_hash($_POST['password'],PASSWORD_DEFAULT);
    // $role=$_POST['role'];
    
    $stmt = $conn->prepare("SELECT email FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
     if ($result->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already registered!';
        $_SESSION['active_form'] = 'register';

    }else{
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
        $stmt->bind_param("sss", $name, $email, $password);
        $stmt->execute();

    }
    header("Location:index2.php");
    exit();
}


if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];

    $result=$conn->query("SELECT * FROM users WHERE email='$email'");
    if($result->num_rows > 0){
        $user=$result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['name']=$user['name'];
            $_SESSION['email']=$user['email'];

            if($user['role']=='admin'){
                header("Location:admin_page.php");

            }else{
                $_SESSION['user_id'] = $user['user_id'];
                header("Location:index.php");
            }
            exit();

        }
    }
    $_SESSION['login_error']='Incorrect email or password';
    $_SESSION['active_form']='login';
    header("Location:index2.php");
    exit();

}


?>