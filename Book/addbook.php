<?php

require_once "../Book/book.php";
$bookObj = new Library();

$book = ["title"=>"", "author"=>"", "genre"=>"", "year"=>"", "publisher"=>"", "copies"=>""];
$errors = ["title"=>"", "author"=>"", "genre"=>"", "year"=>"", "publisher"=>"", "copies"=>""];

    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $book["title"] = trim(htmlspecialchars($_POST["title"]));
        $book["author"] = trim(htmlspecialchars($_POST["author"]));
        $book["genre"] = trim(htmlspecialchars($_POST["genre"]));
        $book["year"] = trim(htmlspecialchars($_POST["year"]));
        $book["publisher"] = trim(htmlspecialchars($_POST["publisher"]));
        $book["copies"] = trim(htmlspecialchars($_POST["copies"]));

        if (empty($book["title"]))
            $errors["title"] = "Book title is required";

        if (empty($book["author"]))
            $book["author"] = "Please site the author";

        if (empty($book["genre"]))
            $book["genre"] = "Please select a genre available";
        
        if (empty($book["year"]))
            $book["year"] = "Publication Year is Required";
        else if (!is_numeric($book["year"]) || $book["year"] <= 0 || $book["year"] > 2025)
            $book["year"] = "Please input a valid year";

        if (empty($book["publisher"]))
            $book["publisher"] = "Please add the publisher";

        if (empty($book["copies"]) && $book["copies"] < 0)
            $book["copies"] = "Please ask for proper amount";
            else if (!is_numeric($book["copies"]))
            $book["copies"] = "Please use a numeric value";

        if (empty(array_filter($errors)))
        {
            $viewBook = new Library();
        foreach($viewBook->viewBook() as $databook)
        {
            if ($databook["title"] == $book["title"])
            {
                $duplicate_title_found = true;
                break;
            }
        }
        
        if ($duplicate_title_found)
            $submit_error = "This title is already in the database";
        else
        {
            $bookObj->title = $book["title"];
            $bookObj->author = $book["author"];
            $bookObj->genre = $book["genre"];
            $bookObj->publication_year = $book["publication_year"];
            $bookObj->publisher = $book["publisher"];
            $bookObj->copies = $book["copies"];
            
            if ($bookObj->addBook())
                $submit_success = "Book was added successfully";
        }      
        }
         else
        $submit_error = "You must fill out the required forms";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=`device-width`, initial-scale=1.0">
    <title>Add Book</title>
    <link rel="stylesheet" href="addbook.css">
</head>
<body>
    <div class="-">
        <div class="container">
            <h1>Book Form</h1>
            <form action="" method="post">
            <label for="title">Title <span>*</span></label>
            <input type="text" name="title" id="title" value="<?= $book["title"]; ?>">
            <p class="error"><?= $error["title"]; ?></p>
            <label for="genre">Genre <span>*</span></label>
            <select name="genre" id="genre">
                <option value="">--Select Genre--</option>
                <option value="history">history</option>
                <option value="science">science</option>
                <option value="fiction">fiction</option>
            </select>
            <p class="error"><?= $error["genre"]; ?></p>
            <label for="author">Author <span>*</span></label>
            <input type="text" name="author" id="author" value="<?= $book["author"]; ?>">
            <p class="error"><?= $error["author"]; ?></p>
            <label for="publication_year">Publication year <span>*</span></label>
            <input type="text" name="publication_year" id="publication_year" value="<?= $book["publication_year"]; ?>">
            <p class="error"><?= $error["publication_year"]; ?></p>
            <label for="publisher">Publisher</label>
            <input type="text" name="publisher" id="publisher" value="<?= $book["publisher"]; ?>">
            <label for="copies">Copies <span>*</span></label>
            <input type="text" name="copies" id="copies" value="<?= $book["copies"]; ?>">
            <p class="error"><?= $error["copies"]; ?></p>
            <br>
            <input type="submit" value="Add Book">
            <p class="error"><?= $submit_error; ?></p>
            <p style="color: green; margin: 0;"><?= $submit_success; ?></p>
            </form>   
            <br>
            <button><a href="viewBook.php">View Book List</a></button>
        </div>
    </div>
</body>
</html>