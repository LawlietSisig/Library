<?php

require_once "book.php";
$bookObj = new Book();

if($_SERVER["REQUEST_METHOD"] == "GET")
    {
    $search = isset($_GET["search"])? trim(htmlspecialchars($_GET["search"])) : "";
    $category = isset($_GET["category"])? trim(htmlspecialchars($_GET["category"])) : "";
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Books</title>
    <form action="" method="get">
        <label for="">Search:</label>
        <input type="search" name="search" id="search" value="<?= $search ?>">
        <select name="category" id="category">
            <option value="">All</option>
            <option value="Home Appliance" <?= (isset($category) && $category == "Home Appliance")? "selected":"" ?>>Home Appliance</option>
            <option value="Gadget" <?= (isset($category) && $category == "Gadget")? "selected":"" ?>>Gadget</option>
        </select>
        <input type="submit" value="Search"></tr>
    <link rel="stylesheet" href="viewbook.css">
</head>
<body>
    <div class=container>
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
    <br>
    </div>
</body>
</html>