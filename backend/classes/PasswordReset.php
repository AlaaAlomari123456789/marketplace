<?php
class PasswordReset
{
    private $codeHash;
    private $expiresAt;
    private $used;

    public function __construct($row)
    {
        $this->codeHash = $row["reset_code_hash"];
        $this->expiresAt = $row["expires_at"];
        $this->used = $row["used"];
    }

    // the link works once and before it expires
    public function isValid($code)
    {
        return $this->used == 0
            && strtotime($this->expiresAt) > time()
            && password_verify($code, $this->codeHash);
    }
}
