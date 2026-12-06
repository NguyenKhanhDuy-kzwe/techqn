<?php

class LoginController {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function checkLogin($username, $password) {

        $username = trim($username);
        $account = new Account($this->db);
        $user = $account->getAccount($username);

        if ($user == false) {
            return false;
        }

        $matkhauDung = password_verify($password, $user['password']);
        if ($matkhauDung == false) {
            return false;
        }

        $this->createSession($user['accountId'], $user['role']);
        return true;
    }

    private function createSession($accountId, $role) {

        $_SESSION['accountId'] = $accountId;
        $_SESSION['role'] = $role;
    }

    public function logout() {
    $_SESSION = [];
    session_destroy();
}
}
