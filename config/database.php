<?php
class Database {
    private static $conn = null;

    public static function connect() {
        if (self::$conn === null) {
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "quanlykhovtu";

            self::$conn = new mysqli($servername, $username, $password, $dbname);
            if (self::$conn->connect_error) {
                die("Connection failed: " . self::$conn->connect_error);
            }
            self::$conn->set_charset("utf8");
        }
        return self::$conn;
    }
}
