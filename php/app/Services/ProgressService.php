<?php

class ProgressService
{
    public function __construct(
        private GoalModel $goals,
        private ActivityModel $activities,
        private NutritionModel $nutrition
    ) {}

    public function recalculate(int $userId): void
    {
        $activities = $this->activities->forUser($userId);
        $nutrition = $this->nutrition->forUser($userId);
        $totalBurned = array_sum(array_map(fn ($a) => (int) $a['calories_burned'], $activities));
        $totalDuration = array_sum(array_map(fn ($a) => (int) $a['duration_minutes'], $activities));
        $totalConsumed = array_sum(array_map(fn ($n) => (int) $n['calories_consumed'], $nutrition));

        foreach ($this->goals->forUser($userId) as $goal) {
            $text = strtolower(($goal['title'] ?? '') . ' ' . ($goal['description'] ?? ''));
            $progress = 0.0;

            if (str_contains($text, 'burn') && (str_contains($text, 'calorie') || str_contains($text, 'kcal'))) {
                $progress = $totalBurned;
            } elseif (str_contains($text, 'lose') || str_contains($text, 'weight loss') || str_contains($text, 'weight reduction')) {
                $progress = round(max(0, ($totalBurned - $totalConsumed) / 7700), 2);
            } elseif (str_contains($text, 'minute') || str_contains($text, 'hour') || str_contains($text, 'min') || str_contains($text, ' hr')) {
                $progress = str_contains($text, 'hour') ? round($totalDuration / 60, 1) : $totalDuration;
            } elseif (str_contains($text, 'session') || str_contains($text, 'workout') || str_contains($text, 'gym') || str_contains($text, 'times')) {
                $progress = count($activities);
            } elseif (str_contains($text, 'run') || str_contains($text, 'swim') || str_contains($text, 'walk') || str_contains($text, 'cycl')) {
                $type = str_contains($text, 'run') ? 'Running' : (str_contains($text, 'swim') ? 'Swimming'
                    : (str_contains($text, 'walk') ? 'Walking' : 'Cycling'));
                $progress = count(array_filter($activities, fn ($a) =>
                    strcasecmp((string) $a['activity_type'], $type) === 0
                ));
            } elseif (str_contains($text, 'eat') || str_contains($text, 'food') || str_contains($text, 'meal') || str_contains($text, 'healthy') || str_contains($text, 'calorie')) {
                $progress = str_contains($text, 'calorie') ? $totalConsumed : count($nutrition);
            } else {
                $progress = count($activities);
            }

            $target = (float) $goal['target_value'];
            $deadline = new DateTimeImmutable((string) $goal['deadline']);
            $today = new DateTimeImmutable('today');
            if ($progress >= $target) {
                $status = 'COMPLETED';
            } elseif ($deadline < $today) {
                $status = 'OVERDUE';
            } elseif ($progress > 0) {
                $status = 'IN_PROGRESS';
            } else {
                $status = 'PENDING';
            }
            $this->goals->updateProgress((int) $goal['goal_id'], $progress, $status);
        }
    }
}
