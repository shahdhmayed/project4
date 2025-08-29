 <?php session_start() ?>
<?php require './conn.php' ?>

<?php
if (isset($_SESSION['auth_user'])) {
    header("Location: .");
}
?>

<?php

if (isset($_POST['action']) && $_POST['action'] === 'register') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $phone = trim($_POST['phone']);

    $sql = "INSERT INTO users (name, email, phone, password) VALUES (?, ?, ? ,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $phone, $hashedPassword); 
    $stmt->execute();
    $_SESSION['success'] = 'User Created Successfully';
    header("Location: login.php");
    die;
}

?>
 <?php require './options/head.php' ?>


<div class="container">
     <?php require './options/alert.php' ?>

    <h1 class="m-5 fw-bold">Register</h1>
    <form class="m-5 w-50" method="post">
        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">User Name</label>
            <input type="text" name="name" class="form-control" id="exampleFormControlInput1" placeholder="User Name">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlInput2" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="exampleFormControlInput2" placeholder="name@example.com">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlInput3" class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" id="exampleFormControlInput3" placeholder="User Phone">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlInput4" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="exampleFormControlInput4" placeholder="User Password">
        </div>
        <div class="mb-3">
            <span>Already Have an Account</span>
            <a class="link-primary" href="login.php">Login</a>
        </div>
    
        <button type="submit" class="btn btn-primary" name="action" value="register">Register</button>
    </form>
</div>
<?php require './options/footer.php' ?>



