<?php
require_once __DIR__ . '/../config/app.php'; require_login();
if(isset($_POST['cancel_id'])) {
    $q=db()->prepare("UPDATE bookings SET status='cancelled' WHERE id=? AND user_id=? AND status='confirmed'");
    $q->execute([(int)$_POST['cancel_id'],current_user()['id']]);
    flash($q->rowCount()?'Booking cancelled.':'Booking could not be cancelled.','error'); redirect('my_bookings.php');
}
$q=db()->prepare("SELECT b.*,s.departure_time,r.origin,r.destination FROM bookings b JOIN schedules s ON s.id=b.schedule_id JOIN routes r ON r.id=s.route_id WHERE b.user_id=? ORDER BY b.created_at DESC");
$q->execute([current_user()['id']]); $rows=$q->fetchAll();
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>My bookings</title></head><body><header><div class="brand">USTED<span> RIDE</span></div><nav><a href="index.php">Home</a><a href="routes.php">Routes</a><a href="logout.php">Logout</a></nav></header><main><h1>My bookings</h1><?php show_flash(); ?><div class="card"><table><tr><th>Reference</th><th>Route</th><th>Departure</th><th>Status</th><th>Action</th></tr><?php foreach($rows as $b): ?><tr><td><?=e($b['booking_reference'])?></td><td><?=e($b['origin'])?> → <?=e($b['destination'])?></td><td><?=e(date('d M Y H:i',strtotime($b['departure_time'])))?></td><td><?=e($b['status'])?></td><td><?php if($b['status']==='confirmed' && strtotime($b['departure_time'])>time()): ?><form method="post"><input type="hidden" name="cancel_id" value="<?=(int)$b['id']?>"><button class="btn danger">Cancel</button></form><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="5">You have no bookings yet.</td></tr><?php endif; ?></table></div></main></body></html>
