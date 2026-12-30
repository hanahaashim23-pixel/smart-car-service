<?php
require 'includes/bootstrap.php';
require 'includes/notify.php';
if (empty($_SESSION['user_id'])) { http_response_code(401); exit; }
$userId = $_SESSION['user_id'];
session_write_close();
create_reminders($userId);
$bookings = query('SELECT b.id, b.status FROM bookings b JOIN cars c ON c.id = b.car_id WHERE c.user_id = ?', [$userId])->fetchAll(PDO::FETCH_KEY_PAIR);
$unread = (int)query('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0', [$userId])->fetchColumn();
header('Content-Type: application/json');
echo json_encode(['unread' => $unread, 'bookings' => (object)$bookings]);
