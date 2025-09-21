<?php

require_once "book.php";
$bookObj = new Book();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Books</title>
</head>
<body>
    <h1>List of Books</h1>
    <button><a href="addbook.php">Add Book</a></button>
    <table border=1>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Publication Year</th>
            <th>Publisher</th>
            <th>Copies</th>
        </tr>
        <?php
        $counter = 1;
        foreach ($bookObj->viewBook() as $book)
        {
        ?>
            <tr>
                <td><?= $counter++ ?></td>
                <td><?= $book["title"] ?></td>
                <td><?= $book["author"] ?></td>
                <td><?= $book["genre"] ?></td>
                <td><?= $book["year"] ?></td>
                <td><?= $book["publisher"] ?></td>
                <td><?= $book["copies"] ?></td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>