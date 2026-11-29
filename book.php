<?php
require_once __DIR__ . '/../config/app.php'; require_once __DIR__ . '/../services/BookingRules.php';
require_login();
$id=(int)($_GET['schedule_id']??$_POST['schedule_id']??0);
$q=db()->prepare("SELECT s.*,r.origin,r.destination FROM schedules s JOIN routes r ON r.id=s.route_id WHERE s.id=? AND r.active=1");
$q->execute([$id]); $s=$q->fetch();
if(!$s) { flash('Schedule not found.','error'); redirect('routes.php'); }
if($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        $pdo=db(); $pdo->beginTransaction();
        $lock=$pdo->prepare("SELECT capacity,status,departure_time FROM schedules WHERE id=? FOR UPDATE"); $lock->execute([$id]); $fresh=$lock->fetch();
        $count=$pdo->prepare("SELECT COUNT(*) FROM bookings WHERE schedule_id=? AND status='confirmed'"); $count->execute([$id]); $booked=(int)$count->fetchColumn();
        if(!$fresh || $fresh['status']!=='scheduled' || strtotime($fresh['departure_time'])<=time() || !canBook((int)$fresh['capacity'],$booked)) {
            $pdo->rollBack(); flash('Sorry, this shuttle is no longer available.','error'); redirect('routes.php');
        }
        $ref=makeBookingReference();
        $ins=$pdo->prepare("INSERT INTO bookings(user_id,schedule_id,booking_reference,status) VALUES(?,?,?,'confirmed')");
        $ins->execute([current_user()['id'],$id,$ref]); $bookingId=(int)$pdo->lastInsertId();
        $pdo->commit();
        require_once __DIR__ . '/../services/SmsService.php';
        $sms=(new SmsService())->sendBookingConfirmation(current_user()['phone']??'', "USTED RIDE booking confirmed. Reference: {$ref}");
        $log=db()->prepare("INSERT INTO notification_logs(user_id,booking_id,channel,status,details) VALUES(?,?, 'SMS', ?, ?)");
        $log->execute([current_user()['id'],$bookingId,(string)$sms['status'],(string)$sms['message']]);
        flash("Booking confirmed. Your reference is {$ref}. " . $sms['message']);
        redirect('my_bookings.php');
    } catch(Throwable $e) {
        if(db()->inTransaction()) db()->rollBack();
        flash('Unable to complete booking. Please try again.','error');
    }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Reserve seat</title></head><body><header><div class="brand">USTED<span> RIDE</span></div><nav><a href="routes.php">Routes</a><a href="my_bookings.php">My bookings</a></nav></header><main><div class="card"><h2>Confirm your reservation</h2><p><strong><?=e($s['origin'])?> → <?=e($s['destination'])?></strong></p><p>Departure: <?=e(date('D, d M Y · H:i',strtotime($s['departure_time'])))?></p><p>Passenger: <?=e(current_user()['name'])?></p><p class="muted">One seat will be reserved under your account.</p><form method="post"><input type="hidden" name="schedule_id" value="<?=$id?>"><button class="btn">Confirm booking</button><a class="btn secondary" href="routes.php">Go back</a></form></div></main></body></html>
