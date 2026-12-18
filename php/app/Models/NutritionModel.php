<?php

class NutritionModel
{
    public function __construct(private PDO $db) {}

    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM nutrition WHERE user_id=? ORDER BY log_date DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM nutrition WHERE log_id=? AND user_id=?');
        $stmt->execute([$id, $userId]);
        $nutrition = $stmt->fetch();
        return $nutrition ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM nutrition WHERE log_id=?');
        $stmt->execute([$id]);
        $nutrition = $stmt->fetch();
        return $nutrition ?: null;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT n.*, u.username FROM nutrition n JOIN users u ON n.user_id=u.user_id ORDER BY log_date DESC'
        )->fetchAll();
    }

    public function add(array $nutrition): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO nutrition (user_id,food_item,calories_consumed,log_date) VALUES (?,?,?,?)'
        );
        return $stmt->execute([
            $nutrition['user_id'], $nutrition['food'], $nutrition['calories'], $nutrition['date'],
        ]);
    }

    public function update(int $id, array $nutrition, ?int $userId = null): bool
    {
        $sql = 'UPDATE nutrition SET food_item=?,calories_consumed=?,log_date=? WHERE log_id=?';
        $params = [
            $nutrition['food'], $nutrition['calories'], $nutrition['date'], $id,
        ];
        if ($userId !== null) {
            $sql .= ' AND user_id=?';
            $params[] = $userId;
        }
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id, ?int $userId = null): bool
    {
        $sql = 'DELETE FROM nutrition WHERE log_id=?';
        $params = [$id];
        if ($userId !== null) {
            $sql .= ' AND user_id=?';
            $params[] = $userId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount() > 0;
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM nutrition')->fetchColumn();
    }
}
