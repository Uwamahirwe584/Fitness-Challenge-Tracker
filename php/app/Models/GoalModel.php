<?php

class GoalModel
{
    public function __construct(private PDO $db) {}

    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM goals WHERE user_id=? ORDER BY deadline');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM goals WHERE goal_id=? AND user_id=?');
        $stmt->execute([$id, $userId]);
        $goal = $stmt->fetch();
        return $goal ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM goals WHERE goal_id=?');
        $stmt->execute([$id]);
        $goal = $stmt->fetch();
        return $goal ?: null;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT g.*, u.username FROM goals g JOIN users u ON g.user_id=u.user_id ORDER BY g.goal_id'
        )->fetchAll();
    }

    public function add(array $goal): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO goals (user_id,title,description,target_value,current_value,startdate,deadline,status)
             VALUES (?,?,?,?,0,?,?,?)'
        );
        return $stmt->execute([
            $goal['user_id'], $goal['title'], $goal['description'], $goal['target'],
            $goal['startdate'], $goal['deadline'], $goal['status'],
        ]);
    }

    public function update(int $id, array $goal, ?int $userId = null): bool
    {
        $sql = 'UPDATE goals SET title=?,description=?,target_value=?,startdate=?,deadline=?,status=? WHERE goal_id=?';
        $params = [
            $goal['title'], $goal['description'], $goal['target'], $goal['startdate'],
            $goal['deadline'], $goal['status'], $id,
        ];
        if ($userId !== null) {
            $sql .= ' AND user_id=?';
            $params[] = $userId;
        }
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function setStatus(int $id, int $userId, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE goals SET status=? WHERE goal_id=? AND user_id=?');
        return $stmt->execute([$status, $id, $userId]);
    }

    public function delete(int $id, ?int $userId = null): bool
    {
        $sql = 'DELETE FROM goals WHERE goal_id=?';
        $params = [$id];
        if ($userId !== null) {
            $sql .= ' AND user_id=?';
            $params[] = $userId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount() > 0;
    }

    public function updateProgress(int $id, float $progress, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE goals SET current_value=?, status=? WHERE goal_id=?');
        return $stmt->execute([$progress, $status, $id]);
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM goals')->fetchColumn();
    }
}
