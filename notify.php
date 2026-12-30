<?php
// A repeated key is ignored, so each event is only announced once.
function notify(int $userId, string $message, string $key): void {
    query('INSERT IGNORE INTO notifications (user_id, message, dedupe_key, created_at) VALUES (?,?,?,?)',
          [$userId, $message, $key, date('Y-m-d H:i:s')]);
}

function create_reminders(int $userId): void {
    $soon = query("SELECT b.id, b.slot_date, b.slot_time, c.plate FROM bookings b JOIN cars c ON c.id = b.car_id
        WHERE c.user_id = ? AND b.status = 'Booked' AND b.slot_date BETWEEN ? AND ?",
        [$userId, date('Y-m-d'), date('Y-m-d', strtotime('+2 days'))]);
    foreach ($soon as $b) {
        notify($userId, "Reminder: {$b['plate']} is booked on {$b['slot_date']} at " . substr($b['slot_time'], 0, 5) . '.', "soon-{$b['id']}");
    }
    $due = query('SELECT * FROM cars WHERE user_id = ? AND (mileage - last_service_mileage >= 8000 OR last_service_date <= ?)',
        [$userId, date('Y-m-d', strtotime('-6 months'))]);
    foreach ($due as $c) {
        notify($userId, "{$c['plate']} looks due for a service. Check AI advice and book a slot.", "due-{$c['id']}-{$c['last_service_mileage']}-{$c['last_service_date']}");
    }
}
