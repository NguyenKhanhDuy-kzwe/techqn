<?php
class Database
{
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "techqn";

    public function connect()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try
        {
            $conn = mysqli_connect(
                $this->host,
                $this->username,
                $this->password,
                $this->database
            );

            mysqli_set_charset($conn, "utf8mb4");

            return $conn;
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            exit("Không thể kết nối cơ sở dữ liệu!");
        }
    }
}
