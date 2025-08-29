 <?php require './conn.php' ?>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'update-books') {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $sql = "INSERT INTO books (title, description) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $title, $description);
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Post Created Successfully';
        header("Location: .");
        die;
    }
}

?>



<?php require './options/head.php' ?>

<?php require './options/nav.php' ?>

<div class="container">
    <h1 class="m-5 fw-bold">Create New Book</h1>
    <form class="m-5 w-50" method="post">
        <div class="mb-3">
            <label for="exampleFormControlInput4" class="form-label">Book Title</label>
            <input type="text" name="title" class="form-control" id="exampleFormControlInput4" placeholder="Book Title">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Book Description</label>
            <textarea class="form-control" name="description" id="exampleFormControlTextarea1" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary" name="action" value="update_book">Update Book</button>
    </form>
</div>

<?php require './options/footer.php' ?>