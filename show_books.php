<?php require './conn.php' ?>

<?php

if (isset($_GET['id'])) {
    $booksid = $_GET['id'];

    $sql = "SELECT * FROM books WHERE id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $booksid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $books = $result->fetch_assoc();
    }
}
?>

<?php require './options/head.php' ?>

<?php require './options/nav.php' ?>

<div class="container">
    <?php require './options/alert.php' ?>

    <?php if (isset($books)) { ?>
        <div class="book m-3">
            <div class="actions text-end">
                <a class="btn btn-success" href="update_books.php"><i class="bi bi-pencil-square"></i></a>
                <form class="d-inline" action="#" method="post">
                    <button type="submit" class="btn btn-danger" href="show_books.php"><i class="bi bi-trash-fill"></i></button>
                </form>
            </div>
            <h2 class="text-center mt-3"><?= $books['title'] ?></h2>
            <p class="m-5"><?= $books['description'] ?></p>
            <span class="d-block">created at:</span>
            <span class="text-secondary"><?= date("F j, Y, g:i a", strtotime($books['created_at'])) ?></span><br>
            <a class="btn btn-primary mt-5" href="index.php">Go to All books</a>
        </div>
    <?php } else { ?>
        <h1 class="text-center m-5">Book NOT FOUND 404!</h1>
    <?php } ?>

</div>

<?php require './options/footer.php' ?>