<?php
require_once __DIR__ . '/../services/BookingRules.php';
$tests = [
 ['empty shuttle has space', canBook(20,0) === true],
 ['last seat is available', canBook(20,19) === true],
 ['full shuttle is unavailable', canBook(20,20) === false],
 ['over capacity is unavailable', canBook(20,21) === false],
 ['zero capacity is unavailable', canBook(0,0) === false],
 ['negative capacity is unavailable', canBook(-1,0) === false],
];
$failed=0;
foreach($tests as [$name,$passed]) {
    echo ($passed ? '[PASS] ' : '[FAIL] ') . $name . PHP_EOL;
    if(!$passed) $failed++;
}
$ref=makeBookingReference();
$valid=preg_match('/^UR-[A-F0-9]{8}$/',$ref)===1;
echo ($valid ? '[PASS] ' : '[FAIL] ') . 'booking reference format' . PHP_EOL;
if(!$valid) $failed++;
echo PHP_EOL . (count($tests)+1-$failed) . '/' . (count($tests)+1) . ' tests passed.' . PHP_EOL;
exit($failed===0?0:1);
