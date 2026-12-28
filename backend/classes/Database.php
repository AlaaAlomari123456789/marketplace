<?php
class Database
{
    private $connection;

    public function __construct($host, $name, $user, $password)
    {
        $this->connection = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $password);
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function getConnection()
    {
        return $this->connection;
    }

    // runs any query, the values are sent separately to prevent SQL injection
    public function query($sql, $values = [])
    {
        $statement = $this->connection->prepare($sql);
        $statement->execute($values);
        return $statement;
    }

    public function select($sql, $values = [])
    {
        return $this->query($sql, $values)->fetchAll(PDO::FETCH_ASSOC);
    }

    // returns one row or null
    public function selectOne($sql, $values = [])
    {
        $rows = $this->select($sql, $values);
        return count($rows) > 0 ? $rows[0] : null;
    }

    // inserts a row and returns its id
    public function add($sql, $values)
    {
        $this->query($sql, $values);
        return $this->connection->lastInsertId();
    }

    public function update($sql, $values)
    {
        $this->query($sql, $values);
    }

    public function remove($sql, $values)
    {
        $this->query($sql, $values);
    }
}
