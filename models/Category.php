<?php
class Category
{
  // DB Stuff
  private $conn;
  private $table = 'categories';

  // Properties
  public $id;
  public $name;
  public $created_at;

  // Constructor with DB
  public function __construct($db)
  {
    $this->conn = $db;
  }

  // Get categories
  public function read()
  {
    // Create query
    $query = 'SELECT
        id,
        name,
        created_at
      FROM
        ' . $this->table . '
      ORDER BY
        created_at DESC';

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Execute query
    $stmt->execute();

    return $stmt;
  }

  // Get Single Category
  public function read_single()
  {
    // Create query
    $query = 'SELECT
          id,
          name,
          created_at
        FROM
          ' . $this->table . '
      WHERE id = ?
      LIMIT 0,1';

    //Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam(1, $this->id);

    // Execute query
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    // set properties
    $this->id = $row['id'];
    $this->name = $row['name'];
    $this->created_at = $row['created_at'];
  }

  // Create Category
  public function create()
  {
    // Create Query
    $this->name = htmlspecialchars(strip_tags($this->name));

    if ($this->name != "") {

      $check_cat_sql = "SELECT name FROM categories WHERE name = :name";
      $check_cat_stmt = $this->conn->prepare($check_cat_sql);

      $check_cat_stmt->bindParam(':name', $this->name);
      $check_cat_stmt->execute();

      if ($check_cat_stmt->fetchColumn()) {
        echo $cat_msg = "Error: This category name already exists!";
        return false;
      } else {
        $query = 'INSERT INTO ' .
          $this->table . '
    SET
      name = :name';

        // Prepare Statement
        $stmt = $this->conn->prepare($query);

        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));

        // Bind data
        $stmt->bindParam(':name', $this->name);

        // Execute query
        if ($stmt->execute()) {
          return true;
        }

        // Print error if something goes wrong
        // printf("Error: $s.\n", $stmt->error);
        printf("Error: %s.\n", $stmt->error);

        return false;
      }
    }
    return false;
  }

  // Update Category
  public function update()
  {

    // Convert single ID into an array if necessary
    $ids = is_array($this->id) ? $this->id : [$this->id];
    // Create query
    $id_placeholders = [];
    foreach ($ids as $key => $id) {
      $id_placeholders[] = ':id' . $key;
    } //modified for if id is passed as integer/string, it'll accept it as an array.

    $this->name = htmlspecialchars(strip_tags($this->name));

    if ($this->name != "") {

      // Check duplicate category name excluding the IDs being updated
      $check_cat_sql = "SELECT name FROM categories 
                         WHERE name = :name 
                         AND id NOT IN (" . implode(',', $id_placeholders) . ")";

      $check_cat_stmt = $this->conn->prepare($check_cat_sql);

      $check_cat_stmt->bindParam(':name', $this->name);
      foreach ($ids as $key => $id) {
        $check_cat_stmt->bindValue(':id' . $key, (int) $id, PDO::PARAM_INT);
      }
      $check_cat_stmt->execute();

      if ($check_cat_stmt->fetchColumn()) {
        echo $cat_msg = "Error: This category name already exists!";
        return false;
      } else {

        // Create Query
        // $query = 'UPDATE ' .
        //   $this->table . '
        // SET
        //   name = :name
        //   WHERE
        //   id = :id';
        $query = 'UPDATE ' .
          $this->table . '
    SET
      name = :name
      WHERE id IN (' . implode(',', $id_placeholders) . ')';

        // Prepare Statement
        $stmt = $this->conn->prepare($query);

        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        // $this->id = htmlspecialchars(strip_tags($this->id)); //commented/ disabled for being able to update multiple categories at a time

        // Bind data
        $stmt->bindParam(':name', $this->name);
        // $stmt-> bindParam(':id', $this->id);

        foreach ($ids as $key => $id) {
          $stmt->bindValue(':id' . $key, (int) $id, PDO::PARAM_INT);
        } //modified for if id is passed as integer/string, it'll accept it as an array.


        // Execute query
        if ($stmt->execute()) {
          return true;
        }

        // Print error if something goes wrong
        // printf("Error: $s.\n", $stmt->error);
        printf("Error: %s.\n", $stmt->error);
        return false;
      }
    }
    return false;
  }

  // Delete Category
  public function delete()
  {

    // Convert single ID into an array if necessary
    $ids = is_array($this->id) ? $this->id : [$this->id];

    // Check IDs
    if (empty($ids)) {
      return false;
    }

    // Create query
    $id_placeholders = [];

    foreach ($ids as $key => $id) {
      $id_placeholders[] = ':id' . $key;
    }
    // Create query
    // $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
    $query = 'DELETE FROM ' . $this->table . ' 
                                WHERE id IN (' . implode(',', $id_placeholders) . ')';

    // Prepare Statement
    $stmt = $this->conn->prepare($query);

    // clean data
    $this->id = htmlspecialchars(strip_tags($this->id));

    // Bind Data
    // $stmt->bindParam(':id', $this->id);
    foreach ($ids as $key => $id) {
      $stmt->bindValue(':id' . $key, (int) $id, PDO::PARAM_INT);
    }


    // Execute query
    if ($stmt->execute()) {
      return true;
    }

    // Print error if something goes wrong
    // printf("Error: $s.\n", $stmt->error);
    printf("Error: %s.\n", $stmt->error);

    return false;
  }
}
