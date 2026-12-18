<?php

class ActivityModel
{
    public function __construct(private PDO $db) {}

    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM activities WHERE user_id=? ORDER BY activity_date DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM activities WHERE activity_id=? AND user_id=?');
        $stmt->execute([$id, $userId]);
        $activity = $stmt->fetch();
        return $activity ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM activities WHERE activity_id=?');
        $stmt->execute([$id]);
        $activity = $stmt->fetch();
        return $activity ?: null;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT a.*, u.username FROM activities a JOIN users u ON a.user_id=u.user_id ORDER BY activity_date DESC'
        )->fetchAll();
    }

    public function add(array $activity): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO activities (user_id,activity_type,duration_minutes,calories_burned,activity_date)
             VALUES (?,?,?,?,?)'
        );
        return $stmt->execute([
            $activity['user_id'], $activity['type'], $activity['duration'],
            $activity['calories'], $activity['date'],
        ]);
    }

    public function update(int $id, array $activity, ?int $userId = null): bool
    {
        $sql = 'UPDATE activities SET activity_type=?,duration_minutes=?,calories_burned=?,activity_date=? WHERE activity_id=?';
        $params = [
            $activity['type'], $activity['duration'], $activity['calories'], $activity['date'], $id,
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
        $sql = 'DELETE FROM activities WHERE activity_id=?';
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
        return (int) $this->db->query('SELECT COUNT(*) FROM activities')->fetchColumn();
    }
}
