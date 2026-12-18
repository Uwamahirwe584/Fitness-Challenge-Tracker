<?php

class UserModel
{
    public function __construct(private PDO $db) {}

    public function findForLogin(string $username): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE user_id = ?');
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function register(array $data): bool
    {
        $sql = 'INSERT INTO users (username, password, email, full_name, role, age, weight_kg, height_cm)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($sql);
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        return $stmt->execute([
            $data['username'], $hash, $data['email'], $data['full_name'], 'USER',
            $data['age'] ?: null, $data['weight'] ?: null, $data['height'] ?: null,
        ]);
    }

    public function updateProfile(array $user): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET full_name=?, email=?, age=?, weight_kg=?, height_cm=? WHERE user_id=?'
        );
        return $stmt->execute([
            $user['full_name'], $user['email'], $user['age'] ?: null,
            ($user['weight_kg'] ?? $user['weight'] ?? null) ?: null,
            ($user['height_cm'] ?? $user['height'] ?? null) ?: null,
            $user['user_id'],
        ]);
    }

    public function addByManager(array $user): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username,password,email,full_name,role,age,weight_kg,height_cm)
             VALUES (?,?,?,?,?,?,?,?)'
        );
        return $stmt->execute([
            $user['username'], password_hash($user['password'], PASSWORD_DEFAULT), $user['email'],
            $user['full_name'], $user['role'], $user['age'] ?: null,
            $user['weight'] ?: null, $user['height'] ?: null,
        ]);
    }

    public function updateByManager(int $id, array $user): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET username=?,email=?,full_name=?,role=?,age=?,weight_kg=?,height_cm=? WHERE user_id=?'
        );
        return $stmt->execute([
            $user['username'], $user['email'], $user['full_name'], $user['role'],
            $user['age'] ?: null, $user['weight'] ?: null, $user['height'] ?: null, $id,
        ]);
    }

    public function updatePassword(int $id, string $password): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password=? WHERE user_id=?');
        return $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public function updateUsername(int $id, string $username): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET username=? WHERE user_id=?');
        return $stmt->execute([$username, $id]);
    }

    public function updateProfilePhoto(int $id, string $photo): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET profile_photo=? WHERE user_id=?');
        return $stmt->execute([$photo, $id]);
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM users ORDER BY user_id')->fetchAll();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE user_id=?');
        return $stmt->execute([$id]);
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
