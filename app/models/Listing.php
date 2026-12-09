<?php

class Listing {
    public static function create($pdo, $data) {
        $planId = !empty($data['plan_id']) ? (int)$data['plan_id'] : 1;
        $categoryId = !empty($data['category_id']) ? (int)$data['category_id'] : 1;
        $stmt = $pdo->prepare('INSERT INTO listings (user_id, category_id, title, description, price, listing_purpose, property_type, bedrooms, bathrooms, property_size, furnished, province, district, sector, cell, plan_id, status, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "active", 0)');
        $ok = $stmt->execute([
            $data['user_id'],
            $categoryId,
            $data['title'],
            $data['description'] ?? '',
            (float)($data['price'] ?? 0),
            !empty($data['listing_purpose']) ? $data['listing_purpose'] : null,
            !empty($data['property_type']) ? $data['property_type'] : null,
            !empty($data['bedrooms']) ? (int)$data['bedrooms'] : null,
            !empty($data['bathrooms']) ? (int)$data['bathrooms'] : null,
            !empty($data['property_size']) ? (float)$data['property_size'] : null,
            array_key_exists('furnished', $data) && $data['furnished'] !== '' ? (int)$data['furnished'] : null,
            !empty($data['province']) ? $data['province'] : 'Kigali',
            !empty($data['district']) ? $data['district'] : 'Gasabo',
            !empty($data['sector']) ? $data['sector'] : '',
            !empty($data['cell']) ? $data['cell'] : '',
            $planId,
        ]);
        return $ok ? (int) $pdo->lastInsertId() : false;
    }

    public static function all($pdo) {
        $stmt = $pdo->query('
            SELECT l.*, c.name AS category_name, p.name AS plan_name, u.full_name AS provider_name, u.phone, u.whatsapp,
                   (SELECT image_path FROM listing_images WHERE listing_id = l.id ORDER BY id ASC LIMIT 1) AS image_path
            FROM listings l 
            LEFT JOIN categories c ON c.id = l.category_id 
            LEFT JOIN plans p ON p.id = l.plan_id 
            LEFT JOIN users u ON u.id = l.user_id 
            ORDER BY l.created_at DESC
        ');
        return $stmt ? $stmt->fetchAll() : [];
    }

    public static function active($pdo) {
        $stmt = $pdo->query('
            SELECT l.*, c.name AS category_name, p.name AS plan_name, u.full_name AS provider_name, u.phone, u.whatsapp,
                   (SELECT image_path FROM listing_images WHERE listing_id = l.id ORDER BY id ASC LIMIT 1) AS image_path
            FROM listings l 
            LEFT JOIN categories c ON c.id = l.category_id 
            LEFT JOIN plans p ON p.id = l.plan_id 
            LEFT JOIN users u ON u.id = l.user_id 
            WHERE l.status IN ("active", "approved")
            ORDER BY l.created_at DESC
        ');
        return $stmt ? $stmt->fetchAll() : [];
    }

    public static function byUser($pdo, $userId) {
        $stmt = $pdo->prepare('
            SELECT l.*, c.name AS category_name, p.name AS plan_name, u.full_name AS provider_name, u.phone, u.whatsapp,
                   (SELECT image_path FROM listing_images WHERE listing_id = l.id ORDER BY id ASC LIMIT 1) AS image_path
            FROM listings l 
            LEFT JOIN categories c ON c.id = l.category_id 
            LEFT JOIN plans p ON p.id = l.plan_id 
            LEFT JOIN users u ON u.id = l.user_id 
            WHERE l.user_id = ? 
            ORDER BY l.created_at DESC
        ');
        $stmt->execute([(int)$userId]);
        return $stmt->fetchAll();
    }

    public static function find($pdo, $id) {
        $stmt = $pdo->prepare('
            SELECT l.*, c.name AS category_name, p.name AS plan_name, u.full_name AS provider_name, u.phone, u.whatsapp, u.email, u.status AS provider_status,
                   (SELECT image_path FROM listing_images WHERE listing_id = l.id ORDER BY id ASC LIMIT 1) AS image_path
            FROM listings l 
            LEFT JOIN categories c ON c.id = l.category_id 
            LEFT JOIN plans p ON p.id = l.plan_id 
            LEFT JOIN users u ON u.id = l.user_id 
            WHERE l.id = ?
        ');
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public static function images($pdo, $listingId) {
        $stmt = $pdo->prepare('SELECT image_path FROM listing_images WHERE listing_id = ? ORDER BY id ASC');
        $stmt->execute([$listingId]);
        return $stmt->fetchAll();
    }

    public static function updateStatus($pdo, $id, $status) {
        $stmt = $pdo->prepare('UPDATE listings SET status = ? WHERE id = ?');
        return $stmt->execute([$status, (int) $id]);
    }

    public static function update($pdo, $id, $userId, $data) {
        $allowed = ['title', 'category_id', 'description', 'price', 'listing_purpose', 'property_type', 'bedrooms', 'bathrooms', 'property_size', 'furnished', 'province', 'district', 'sector', 'cell', 'plan_id'];
        $sets = [];
        $params = [];
        foreach ($allowed as $col) {
            if (array_key_exists($col, $data)) {
                $sets[] = "$col = ?";
                $params[] = $data[$col] === '' ? null : $data[$col];
            }
        }
        if (empty($sets)) return false;
        $params[] = (int)$id;
        $params[] = (int)$userId;
        $stmt = $pdo->prepare('UPDATE listings SET ' . implode(', ', $sets) . ' WHERE id = ? AND user_id = ?');
        return $stmt->execute($params);
    }

    public static function toggleFeatured($pdo, $id, $planId) {
        $stmt = $pdo->prepare('UPDATE listings SET plan_id = ? WHERE id = ?');
        return $stmt->execute([(int) $planId, (int) $id]);
    }

    public static function getViewCount($pdo, $listingId) {
        $stmt = $pdo->prepare('SELECT COUNT(*) AS count FROM listing_views WHERE listing_id = ?');
        $stmt->execute([(int) $listingId]);
        $row = $stmt->fetch();
        return (int) ($row['count'] ?? 0);
    }

    public static function getLikeCount($pdo, $listingId) {
        $stmt = $pdo->prepare('SELECT COUNT(*) AS count FROM listing_likes WHERE listing_id = ?');
        $stmt->execute([(int) $listingId]);
        $row = $stmt->fetch();
        return (int) ($row['count'] ?? 0);
    }
}
