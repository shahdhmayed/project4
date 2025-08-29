<?php session_start() ?>
<?php require './conn.php' ?>

<?php

$sql = "SELECT * FROM Books ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

?>

<?php require './options/head.php' ?>

<?php require './options/nav.php' ?>

<div class="container">
    <?php require './options/alert.php' ?>

    <a class="my-3 btn btn-primary" href="create_books.php">Create New Book</a>

    <div class="Books">

        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="card text-center my-3">
                <div class="card-header">
                    Featured
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?= $row['title'] ?></h5>
                    <p class="card-text text-start"><?= substr($row['description'], 0, 200) . '.....' ?></p>
                    <a href="show_books.php?id=<?= $row['id'] ?>" class="btn btn-primary">Book Details</a>
                    <!-- <form action="./show-books.php">
                    <button type="submit" class="btn btn-primary" name="id" value="<?= $row['id'] ?>">Books Details</button>
                    </form> -->
                </div>
                <div class="card-footer text-body-secondary">
                    <?= date("F j, Y, g:i a", strtotime($row['created_at'])) ?>
                    
                </div>
            </div>
        <?php } ?>

    </div>
</div>

<?php require './options/footer.php' ?>
