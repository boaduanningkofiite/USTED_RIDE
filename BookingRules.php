<?php
declare(strict_types=1);

function canBook(int $capacity, int $alreadyBooked): bool {
    return $capacity > 0 && $alreadyBooked < $capacity;
}
function makeBookingReference(): string {
    return 'UR-' . strtoupper(bin2hex(random_bytes(4)));
}
