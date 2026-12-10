<?php
declare(strict_types=1);

/** Additive operations tables; existing public booking records are never rewritten. */
function operationsDb(): PDO {
    $db = bookingDb();
    $db->exec('CREATE TABLE IF NOT EXISTS reservation_state (
        reference TEXT PRIMARY KEY, status TEXT NOT NULL DEFAULT "pending",
        source TEXT NOT NULL DEFAULT "website", staff_note TEXT NOT NULL DEFAULT "",
        version INTEGER NOT NULL DEFAULT 0, updated_at TEXT NOT NULL,
        FOREIGN KEY(reference) REFERENCES bookings(reference))');
    $db->exec('CREATE TABLE IF NOT EXISTS reservation_events (
        id INTEGER PRIMARY KEY AUTOINCREMENT, reference TEXT NOT NULL,
        event TEXT NOT NULL, created_at TEXT NOT NULL, FOREIGN KEY(reference) REFERENCES bookings(reference))');
    $db->exec('CREATE TABLE IF NOT EXISTS staff_login_attempts (
        bucket TEXT PRIMARY KEY, attempts INTEGER NOT NULL, expires INTEGER NOT NULL)');
    return $db;
}
function reservationStatuses(): array {return ['pending','confirmed','declined','cancelled'];}
function reservationTransitions(string $status): array {
    return match($status){'pending'=>['pending','confirmed','declined','cancelled'],'confirmed'=>['confirmed','cancelled'],default=>[$status]};
}
function reservationSelect(): string {
    return 'SELECT b.reference,b.created_at,b.details,b.email_state,b.whatsapp_state,
        COALESCE(s.status,"pending") AS status, COALESCE(s.source,"website") AS source,
        COALESCE(s.staff_note,"") AS staff_note,COALESCE(s.version,0) AS version
        FROM bookings b LEFT JOIN reservation_state s ON b.reference=s.reference';
}
function decodeReservation(array $row): array {
    $row['details']=json_decode($row['details'],true,512,JSON_THROW_ON_ERROR);
    $row['version']=(int)$row['version'];return $row;
}
function reservationGet(PDO $db,string $ref): ?array {
    $s=$db->prepare(reservationSelect().' WHERE b.reference=?');$s->execute([$ref]);$r=$s->fetch(PDO::FETCH_ASSOC);
    return $r?decodeReservation($r):null;
}
function reservationList(PDO $db,string $status='',string $query='',int $page=1): array {
    $where=[];$args=[];
    if(in_array($status,reservationStatuses(),true)){$where[]='COALESCE(s.status,"pending")=?';$args[]=$status;}
    if($query!==''){$where[]='(instr(lower(b.reference),lower(?))>0 OR instr(lower(b.details),lower(?))>0)';$args[]=$query;$args[]=$query;}
    $sql=reservationSelect().($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY b.created_at DESC,b.reference DESC LIMIT 51 OFFSET '.(max(0,min(10000,$page-1))*50);
    $s=$db->prepare($sql);$s->execute($args);return array_map('decodeReservation',$s->fetchAll(PDO::FETCH_ASSOC));
}
function reservationUpdate(PDO $db,string $ref,int $version,string $status,string $note,bool $checked): bool {
    if(!in_array($status,reservationStatuses(),true)||strlen($note)>2000||!preg_match('//u',$note))return false;
    $db->exec('BEGIN IMMEDIATE');
    try {
        $old=reservationGet($db,$ref);
        if(!$old||$old['version']!==$version||!in_array($status,reservationTransitions($old['status']),true)||($status==='confirmed'&&$old['status']!=='confirmed'&&!$checked)){
            $db->exec('ROLLBACK');return false;
        }
        $s=$db->prepare('INSERT INTO reservation_state(reference,status,source,staff_note,version,updated_at) VALUES(?,?,?,?,?,?)
            ON CONFLICT(reference) DO UPDATE SET status=excluded.status,staff_note=excluded.staff_note,version=excluded.version,updated_at=excluded.updated_at');
        $s->execute([$ref,$status,$old['source'],$note,$version+1,gmdate('c')]);
        $event=$old['status']!==$status?$old['status'].' -> '.$status:'Staff note updated';
        $s=$db->prepare('INSERT INTO reservation_events(reference,event,created_at) VALUES(?,?,?)');$s->execute([$ref,$event,gmdate('c')]);
        $db->exec('COMMIT');return true;
    }catch(Throwable $e){$db->exec('ROLLBACK');throw $e;}
}
function manualReservationErrors(array $v,string $day): array {
    $errors=bookingErrors($v,$day);
    if($v['email']===''&&$v['phone']!=='')$errors=array_values(array_diff($errors,['Enter a valid email address.']));
    if($v['email']===''&&$v['phone']==='')$errors[]='Enter an email or phone number.';
    return $errors;
}
function reservationCreateManual(PDO $db,array $v,string $source): array {
    if(!in_array($source,['phone','email','whatsapp','walk-in','other'],true)||manualReservationErrors($v,today()))throw new InvalidArgumentException('Invalid manual reservation');
    $db->exec('BEGIN IMMEDIATE');
    try{
        $r=bookingRecord($db,$v);
        if($r['new']){
            $s=$db->prepare('INSERT INTO reservation_state(reference,status,source,updated_at) VALUES(?,"pending",?,?)');$s->execute([$r['reference'],$source,gmdate('c')]);
            $s=$db->prepare('UPDATE bookings SET email_state="not_applicable",whatsapp_state="not_applicable" WHERE reference=?');$s->execute([$r['reference']]);
            $s=$db->prepare('INSERT INTO reservation_events(reference,event,created_at) VALUES(?,"Manual request created",?)');$s->execute([$r['reference'],gmdate('c')]);
        }
        $db->exec('COMMIT');return $r;
    }catch(Throwable $e){$db->exec('ROLLBACK');throw $e;}
}
function reservationHistory(PDO $db,string $ref): array {
    $s=$db->prepare('SELECT event,created_at FROM reservation_events WHERE reference=? ORDER BY id DESC LIMIT 100');$s->execute([$ref]);return $s->fetchAll(PDO::FETCH_ASSOC);
}
function reservationCalendar(PDO $db,string $month): array {
    if(!preg_match('/^\d{4}-\d{2}$/D',$month)||!validDate($month.'-01'))throw new InvalidArgumentException('Invalid month');
    $first=new DateTimeImmutable($month.'-01');$next=$first->modify('first day of next month');
    $days=[];for($d=$first;$d<$next;$d=$d->modify('+1 day'))$days[$d->format('Y-m-d')]=[];
    // Request dates are not inventory. Stay dates occupy nights [arrival, checkout);
    // safari/tour dates only indicate departure. Combined entries indicate stay nights.
    $s=$db->prepare(reservationSelect().' WHERE COALESCE(s.status,"pending") IN ("pending","confirmed")
        AND json_extract(b.details,"$.start") < ? AND
        (json_extract(b.details,"$.start") >= ? OR json_extract(b.details,"$.end") > ?) ORDER BY b.created_at');
    $s->execute([$next->format('Y-m-d'),$month.'-01',$month.'-01']);
    while($row=$s->fetch(PDO::FETCH_ASSOC)){
        $r=decodeReservation($row);$v=$r['details'];
        $isStay=in_array($v['mode'],['stay','combined'],true);
        foreach($days as $date=>&$entries)if($isStay?($date>=$v['start']&&$date<$v['end']):$date===$v['start']){
            $entries[]=['reference'=>$r['reference'],'status'=>$r['status'],'mode'=>$v['mode'],'guests'=>$v['guests']];
        }unset($entries);
    }
    return $days;
}
