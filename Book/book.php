<?php

require_once "databases.php";

class Book
{
    public $title = "";
    public $author = "";
    public $genre = "";
    public $year = "";
    public $publisher = "";
    public $copies = "";

    protected $db;

    public function __construct()
    {
        $this->db = new Database();
    }
    public function addBook()
    {
        $sql = "INSERT INTO book (title, author, genre, year, publisher, copies) VALUE (:title, :author, :genre, :year, :publisher, :copies)";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":title", $this->title);
        $query->bindParam(":author", $this->author);
        $query->bindParam(":genre", $this->genre);
        $query->bindParam(":year", $this->year);
        $query->bindParam(":publisher", $this->publisher);
        $query->bindParam(":copies", $this->copies);

        return $query->execute();
    }
    
    public function viewBook()
    {
        $sql = "SELECT * from book ORDER BY NAME ASC";
        $query = $this->db->connect()->prepare($sql);

        if ($query->execute())
            return $query->fetchAll();
        else
            return null;
    }
}