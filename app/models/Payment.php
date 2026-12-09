<?php

class Payment {
    public static function create($pdo, $data) {
        $stmt = $pdo->prepare('INSERT INTO payments (user_id, plan_id, transaction_id, sender_name, sender_phone, amount, status, method) VALUES (?, ?, ?, ?, ?, ?, "pending", ?)');
        return $stmt->execute([
            (int) $data['user_id'],
            (int) $data['plan_id'],
            $data['transaction_id'] ?? null,
            $data['sender_name'] ?? null,
            $data['sender_phone'] ?? null,
            (float) ($data['amount'] ?? 0),
            $data['method'] ?? 'mobile_money',
        ]);
    }

    public static function all($pdo) {
        if (!$pdo) return [];
        $stmt = $pdo->query('
            SELECT p.*, 
                   u.full_name AS user_name, 
                   u.email AS user_email,
                   u.phone AS user_phone,
                   pl.name AS plan_name,
                   pl.price AS plan_price
            FROM payments p 
            LEFT JOIN users u ON u.id = p.user_id 
            LEFT JOIN plans pl ON pl.id = p.plan_id 
            ORDER BY p.created_at DESC
        ');
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    public static function find($pdo, $id) {
        if (!$pdo) return false;
        $stmt = $pdo->prepare('
            SELECT p.*, 
                   u.full_name AS user_name, 
                   u.email AS user_email,
                   u.phone AS user_phone,
                   pl.name AS plan_name,
                   pl.price AS plan_price,
                   pl.duration_months
            FROM payments p 
            LEFT JOIN users u ON u.id = p.user_id 
            LEFT JOIN plans pl ON pl.id = p.plan_id 
            WHERE p.id = ?
        ');
        $stmt->execute([(int) $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function forUser($pdo, $userId) {
        if (!$pdo) return [];
        $stmt = $pdo->prepare('
            SELECT p.*, pl.name AS plan_name, pl.price AS plan_price
            FROM payments p
            LEFT JOIN plans pl ON pl.id = p.plan_id
            WHERE p.user_id = ?
            ORDER BY p.created_at DESC
        ');
        $stmt->execute([(int) $userId]);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    public static function updateStatus($pdo, $id, $status) {
        $stmt = $pdo->prepare('UPDATE payments SET status = ?, approved_at = CASE WHEN ? = "approved" THEN NOW() ELSE approved_at END WHERE id = ?');
        return $stmt->execute([$status, $status, (int) $id]);
    }
}