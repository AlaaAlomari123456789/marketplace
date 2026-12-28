<?php
class UserService
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // creates the correct object depending on the role
    private function createUser($row)
    {
        if ($row["role"] == "ADMIN") {
            return new Admin($row);
        }
        if ($row["role"] == "BUSINESS_OWNER") {
            return new BusinessOwner($row);
        }
        return new Customer($row);
    }

    public function getUserById($id)
    {
        $row = $this->db->selectOne("SELECT * FROM users WHERE user_id = ?", [$id]);
        return $row ? $this->createUser($row) : null;
    }

    private function findByEmail($email)
    {
        return $this->db->selectOne("SELECT * FROM users WHERE email = ?", [$email]);
    }

    // returns an error message, or an empty string if the password is ok
    private function checkPassword($password, $confirmation)
    {
        if (strlen($password) < 8 || !preg_match("/[a-z]/", $password) || !preg_match("/[A-Z]/", $password)
            || !preg_match("/[0-9]/", $password) || !preg_match("/[^A-Za-z0-9]/", $password)) {
            return "The password is too weak.";
        }
        if ($password != $confirmation) {
            return "Passwords do not match.";
        }
        return "";
    }

    // returns an error message, or an empty string on success
    public function register($fullName, $email, $phone, $password, $confirmation, $role)
    {
        if ($fullName == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Enter your name and a valid email.";
        }
        if (!preg_match("/^\+?[0-9]{9,15}$/", $phone)) {
            return "Enter a valid phone number.";
        }
        if ($role != "CUSTOMER" && $role != "BUSINESS_OWNER") {
            return "Choose an account type.";
        }
        $error = $this->checkPassword($password, $confirmation);
        if ($error != "") {
            return $error;
        }
        if ($this->findByEmail($email)) {
            return "This email is already registered.";
        }

        // business owners wait for the admin approval
        $status = ($role == "BUSINESS_OWNER") ? "PENDING" : "APPROVED";

        $id = $this->db->add(
            "INSERT INTO users (full_name, email, phone_number, password_hash, role, approval_status)
             VALUES (?, ?, ?, ?, ?, ?)",
            [$fullName, $email, $phone, password_hash($password, PASSWORD_DEFAULT), $role, $status]
        );
        $this->startSession($id);
        return "";
    }

    // returns the user object, or null if the data is wrong
    public function login($email, $password)
    {
        $row = $this->findByEmail($email);
        if (!$row || !password_verify($password, $row["password_hash"])) {
            return null;
        }
        $this->startSession($row["user_id"]);
        return $this->createUser($row);
    }

    private function startSession($userId)
    {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $userId;
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
    }

    public function resetPassword($email, $siteUrl)
    {
        $user = $this->findByEmail($email);
        if (!$user) {
            return;
        }
        $code = bin2hex(random_bytes(16));
        $this->db->remove("DELETE FROM password_resets WHERE user_id = ?", [$user["user_id"]]);
        $this->db->add(
            "INSERT INTO password_resets (user_id, reset_code_hash, expires_at) VALUES (?, ?, ?)",
            [$user["user_id"], password_hash($code, PASSWORD_DEFAULT), date("Y-m-d H:i:s", time() + 1800)]
        );

        // we don't have a mail server, so the link is written in a file
        $link = $siteUrl . "/reset-password.php?email=" . urlencode($email) . "&code=" . $code;
        file_put_contents(__DIR__ . "/../logs/mail.log", "To: $email\n$link\n\n", FILE_APPEND);
    }

    public function completePasswordReset($email, $code, $password, $confirmation)
    {
        $user = $this->findByEmail($email);
        $row = null;
        if ($user) {
            $row = $this->db->selectOne("SELECT * FROM password_resets WHERE user_id = ?", [$user["user_id"]]);
        }
        if (!$row || !(new PasswordReset($row))->isValid($code)) {
            return "This reset link is invalid or has expired.";
        }
        $error = $this->checkPassword($password, $confirmation);
        if ($error != "") {
            return $error;
        }
        $this->db->update("UPDATE users SET password_hash = ? WHERE user_id = ?",
            [password_hash($password, PASSWORD_DEFAULT), $user["user_id"]]);
        $this->db->update("UPDATE password_resets SET used = 1 WHERE user_id = ?", [$user["user_id"]]);
        return "";
    }

    public function createAdmin($email, $password)
    {
        $this->db->add(
            "INSERT INTO users (full_name, email, phone_number, password_hash, role, approval_status)
             VALUES ('Administrator', ?, '0000000000', ?, 'ADMIN', 'APPROVED')",
            [$email, password_hash($password, PASSWORD_DEFAULT)]
        );
    }
}
