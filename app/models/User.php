<?php
class User extends Model
{
    // public function findByEmail(string $email): ?array
    // {
    //     $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    //     $stmt->execute([$email]);
    //     $row = $stmt->fetch();
    //     return $row ?: null;
    // }

    public function all(): array
    {
        return $this->db->query('SELECT id, name, email, created_at FROM users ORDER BY id DESC')->fetchAll();
    }
    public function findByEmail($email) {
    $stmt = Database::connect()->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);
    return $stmt->fetch();
}

}
