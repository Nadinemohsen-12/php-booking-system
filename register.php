<?php
require_once "dbconnection.php";
session_start();
if (!empty($_SESSION['errors'])) {
    foreach ($_SESSION['errors'] as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
    unset($_SESSION['errors']);
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $full_name = trim($_POST['fname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['pass'] ?? '';
    $confirm_password = $_POST['confirm_pass'] ?? '';
   

    $errors = [];
    
    if (empty($full_name)) {
        $errors[] = "Full name is required.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

  if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header("Location: register.php");
    exit();
}


    //email exists or not
    $conn = get_db_connect();
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
   $stmt->execute();
   $result = $stmt->get_result();
   if ($result->num_rows > 0){
        echo "<p style='color:red;'>Email already registered. Please use another.</p>";
        exit;
    }
    $stmt->close();
   
    
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
     $conn = get_db_connect();
    
    $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')";  
    var_dump($conn);
    if (!$conn || !($conn instanceof mysqli)) {
    die("Invalid or no DB connection.");
}
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
    die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
}
    $stmt->bind_param("sss", $full_name, $email, $hashed_password);

    if (!$stmt->execute()) {
        echo "Failed to register user: " . $stmt->error;
        exit;
    }
    else{
            
            if($stmt->affected_rows>0){
            $newid=$stmt->insert_id;
            $stmt->close();  
            $_SESSION['user_id'] = $newid;
            $_SESSION['name'] = $full_name;
            $_SESSION['email'] = $email;
            header("Location: index.php");
            exit();   
            }      
       
               else{
          echo "can not add user";
          header("Location:register.php");
                   }
    }
    

}

?>



<html>

<head>
      <meta charset="utf-8" />
      <title>Register</title>
      <link rel="stylesheet"  href="css/style.css">
</head>



<body>
    <?php include 'header.php'; ?>
   
<div id="form1">
   <form action="register.php" method="POST">
    <div id="header1">
         <p id="header2">Create a new account</p>
         <p id="header3"> its quick and easy</p>
    </div>
    <hr>
     <label>Full Name</label><br>
    <input type="text"  id="inputs" name="fname"  required id="info"> 
    
    <div>
    <label id="label2" >Date of birth?</label><br>
    <input type="date" name="hdate" class="select" value=" ?>">
    </div>
   
     <label>Email Address</label>
    <input type="text" name="email"  required id="info">
     <label>Password</label>
    <input type="password" name="pass" required id="info"> 
     <label>Confirm Password</label>
     <input type="password" name="confirm_pass"  required id="info"> 
    
     <br><br>
    <button id="button" name="signup">Sign Up</button> <br>
    <a href="" id="link">Already have an account?</a>
   </form>
</div>
<?php include 'footer.php'; ?>
</body>
</html>