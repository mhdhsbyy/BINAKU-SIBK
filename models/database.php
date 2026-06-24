<?php

if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'sibk');
}

class Database
{
    protected $mysqli;
    protected $query;

    public function __construct()
    {
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->mysqli->connect_errno) {
            die("Failed to connect to MySQL: " . $this->mysqli->connect_error);
        }
    }

    public function table($table)
    {
        $this->query = "SELECT * FROM `$table`";
        return $this;
    }

    private function escape($value)
    {
        if (is_null($value)) {
            return "NULL";
        }

        if (is_numeric($value)) {
            return $value;
        }

        return "'" . $this->mysqli->real_escape_string($value) . "'";
    }

    public function where($arr = array())
    {
        $conditions = [];

        foreach ($arr as $key => $value) {
            $conditions[] = "`$key` = " . $this->escape($value);
        }

        $this->query .= " WHERE " . implode(" AND ", $conditions);

        return $this;
    }

    public function select(...$arr)
    {
        $columns = [];

        foreach ($arr as $value) {
            $columns[] = "`$value`";
        }

        $sql = implode(", ", $columns);
        $this->query = str_replace('*', $sql, $this->query);

        return $this;
    }

    public function orderBy($arr = array())
    {
        $orders = [];

        foreach ($arr as $key => $value) {
            $orders[] = "`$key` " . strtoupper($value);
        }

        $this->query .= " ORDER BY " . implode(", ", $orders);

        return $this;
    }

    public function get()
    {
        $result = $this->mysqli->query($this->query);

        if (!$result) {
            die("Query error: " . $this->mysqli->error . "<br>Query: " . $this->query);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function first()
    {
        $this->query .= " LIMIT 1";

        $result = $this->mysqli->query($this->query);

        if (!$result) {
            die("Query error: " . $this->mysqli->error . "<br>Query: " . $this->query);
        }

        return $result->fetch_assoc();
    }

    public function insert($arr = array())
    {
        $this->query = str_replace('SELECT * FROM', 'INSERT INTO', $this->query);

        $columns = [];
        $values = [];

        foreach ($arr as $key => $value) {
            $columns[] = "`$key`";
            $values[] = $this->escape($value);
        }

        $this->query .= " (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $values) . ")";

        $result = $this->mysqli->query($this->query);

        if (!$result) {
            die("Insert error: " . $this->mysqli->error . "<br>Query: " . $this->query);
        }

        return true;
    }

    public function insert_batch($arr = array())
    {
        if (empty($arr)) {
            return false;
        }

        $this->query = str_replace('SELECT * FROM', 'INSERT INTO', $this->query);

        $columns = [];

        foreach ($arr[0] as $key => $value) {
            $columns[] = "`$key`";
        }

        $rows = [];

        foreach ($arr as $data) {
            $values = [];

            foreach ($data as $value) {
                $values[] = $this->escape($value);
            }

            $rows[] = "(" . implode(", ", $values) . ")";
        }

        $this->query .= " (" . implode(", ", $columns) . ") VALUES " . implode(", ", $rows);

        $result = $this->mysqli->query($this->query);

        if (!$result) {
            die("Insert batch error: " . $this->mysqli->error . "<br>Query: " . $this->query);
        }

        return true;
    }

    public function update($arr = array())
    {
        $this->query = str_replace('SELECT * FROM', 'UPDATE', $this->query);

        $part = explode('WHERE', $this->query);

        $sets = [];

        foreach ($arr as $key => $value) {
            $sets[] = "`$key` = " . $this->escape($value);
        }

        if (count($part) == 1) {
            $this->query = $part[0] . " SET " . implode(", ", $sets);
        } else {
            $this->query = $part[0] . " SET " . implode(", ", $sets) . " WHERE " . $part[1];
        }

        $result = $this->mysqli->query($this->query);

        if (!$result) {
            error_log("Update error: " . $this->mysqli->error . " | Query: " . $this->query);
            return false;
        }

        return true;
    }

    public function delete()
    {
        $this->query = str_replace('SELECT *', 'DELETE', $this->query);

        $result = $this->mysqli->query($this->query);

        if (!$result) {
            die("Delete error: " . $this->mysqli->error . "<br>Query: " . $this->query);
        }

        return true;
    }

    public function query($sql)
    {
        $result = $this->mysqli->query($sql);

        if ($result === false) {
            die("Query error: " . $this->mysqli->error . "<br>Query: " . $sql);
        }

        if ($result === true) {
            return true;
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function lastInsertId()
    {
        return $this->mysqli->insert_id;
    }
}
