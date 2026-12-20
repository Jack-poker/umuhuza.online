<?php

class Plan {
    public static function all($pdo) {
        if (!$pdo) return [];
        $stmt = $pdo->query('SELECT * FROM plans ORDER BY id ASC');
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    public static function currentForUser($pdo, $userId) {
        if (!$pdo) return ['id' => 1, 'name' => 'Free', 'listing_limit' => 5];
        $stmt = $pdo->prepare('
            SELECT p.* 
            FROM user_plans up 
            JOIN plans p ON p.id = up.plan_id 
            WHERE up.user_id = ? 
              AND up.status = "active" 
              AND (up.ends_at IS NULL OR up.ends_at > NOW())
            ORDER BY up.id DESC 
            LIMIT 1
        ');
        $stmt->execute([(int)$userId]);
        $plan = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$plan) {
            $stmtDefault = $pdo->query('SELECT * FROM plans WHERE id = 1 LIMIT 1');
            $plan = $stmtDefault ? $stmtDefault->fetch(PDO::FETCH_ASSOC) : null;
            if (!$plan) {
                $plan = ['id' => 1, 'name' => 'Free', 'listing_limit' => 5];
            }
        }
        return $plan;
    }
}
