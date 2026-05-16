<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/json.php';
require_staff();
$s = db()->query("SELECT p.id, p.full_name, p.phone, p.membership_id, u.email, GROUP_CONCAT(r.role) AS roles
                  FROM profiles p
                  JOIN users u ON u.id = p.id
                  LEFT JOIN user_roles r ON r.user_id = p.id
                  GROUP BY p.id ORDER BY p.created_at DESC LIMIT 500");
json_out($s->fetchAll());
