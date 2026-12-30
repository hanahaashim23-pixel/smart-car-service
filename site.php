<?php
// PLACEHOLDERS: replace with your team's business details.
const SITE_PHONE = '011 000 0000';
const SITE_EMAIL = 'hello@example.com';
const SITE_ADDRESS = 'No. 00, Example Road, Colombo';
const SITE_HOURS = 'Every day, 9:00 am to 5:00 pm';

const SERVICE_INFO = [
    'Oil change' => ['oil', 'Fresh engine oil and a filter check to reduce wear and keep the engine running smoothly.'],
    'Tire rotation' => ['tire', 'We move the tyres between positions so they wear evenly and last longer.'],
    'Brake inspection' => ['brake', 'Pads, discs and brake fluid are checked so you can stop safely.'],
    'Full engine check-up' => ['engine', 'A wider look at the engine, fluids, belts and battery to catch problems early.'],
];

function service_cards(bool $loggedIn): void {
    echo '<div class="grid">';
    foreach (SERVICE_INFO as $name => [$image, $text]) {
        echo '<section class="card service"><img src="assets/img/' . $image . '.svg" alt="" width="72" height="72">';
        echo '<h3>' . e($name) . '</h3><p>' . e($text) . '</p>';
        echo '<a class="button" href="' . ($loggedIn ? 'book.php' : 'register.php') . '">Book now</a></section>';
    }
    echo '</div>';
}
