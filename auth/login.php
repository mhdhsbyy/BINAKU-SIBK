<?php
require_once 'models/database.php';
session_start();

class Login
{

    private $mysqli;

    function __construct()
    {
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->mysqli->connect_errno) {
            echo "Failed to connect to MySql " . $this->mysqli->connect_error;
        }
    }

    function login()
    {
        $username = $_POST['username'];
        $pass = $_POST['password'];

        if (empty($username) || empty($pass)) {
            echo "<script> alert('Username dan Password tidak boleh kosong!') </script>";
        } else {
            $sql = "SELECT * FROM guru_bk WHERE username = ?";
            $q = $this->mysqli->prepare($sql);
            $q->bind_param('s', $username);
            $q->execute();
            $result = $q->get_result();

            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();

                if (password_verify($pass, $user['password'])) {
                    $_SESSION['user_id'] = $user['id_gurubk'];
                    $_SESSION['id_gurubk'] = $user['id_gurubk'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['first_name'] = $user['first_name'];
                    $_SESSION['last_name'] = $user['last_name'];
                    $_SESSION['nama_lengkap'] = $user['first_name'] . ' ' . $user['last_name'];
                    $_SESSION['foto'] = $user['foto'] ?? '';

                    header('location: ../views/dashboard/dashboard.php');
                    exit();
                } else {
                    echo "<script> alert('Password Salah!') </script>";
                }
            } else {
                echo "<script> alert('Username tidak ditemukan!') </script>";
            }

            $q->close();
        }
    }
}
