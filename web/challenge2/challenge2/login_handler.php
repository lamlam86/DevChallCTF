<?php

function fil($str) {
    return str_replace("GarBarCa", "GBC", $str);
}

class x {
    public $username;
    public $password;
    public $isAdmin = false;

    public function __construct($username, $password) {
        $this->username = $username;
        $this->password = $password;
    }

    public function __wakeup() {
        if ($this->isAdmin) {
            if (file_exists("flag.php")) {
                include "flag.php";
                $Secret= '<pre>XinChao Admin! Here is your flag: ' . htmlspecialchars($flag, ENT_QUOTES, 'UTF-8') . "</pre>";
                echo $Secret;
            } else {
                echo "<pre class='error-message'>Lỗi: Không tìm thấy file flag.php.</pre>";
            }
        } else {
            echo "Incorrect credentials.<br>"; 
        }
    }
}

// Read GET params (safe default)
$username = isset($_GET['username']) ? $_GET['username'] : '';
$password = isset($_GET['password']) ? $_GET['password'] : '';

$ser = fil(serialize(new x($username, $password)));
$o = @unserialize($ser);

// Debug option to show source
if (isset($_GET['debug'])) {
    highlight_file(__FILE__);
}
?>