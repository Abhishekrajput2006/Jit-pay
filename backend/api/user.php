<?php
declare(strict_types=1); require dirname(__DIR__).'/bootstrap.php';
$method=$_SERVER['REQUEST_METHOD']; $action=$_GET['action']??''; $d=json_in();
if($method==='GET' && $action==='csrf') out(['csrf'=>csrf()]);
if($action==='me'||$action==='wallet'||$action==='withdrawals'){
 $uid=user_required();$s=$pdo->prepare('SELECT id,user_code,full_name,mobile,balance FROM users WHERE id=?');$s->execute([$uid]);$u=$s->fetch();
 if($action==='me'||$action==='wallet')out(['user'=>$u,'csrf'=>csrf()]);
 $s=$pdo->prepare('SELECT request_code,amount,payout_name,payout_details,status,admin_note,created_at,updated_at FROM withdrawals WHERE user_id=? ORDER BY id DESC LIMIT 100');$s->execute([$uid]);out(['withdrawals'=>$s->fetchAll(),'csrf'=>csrf()]);
}
if($method!=='POST') out(['error'=>'Method not allowed'],405);
require_csrf();
if($action==='register'){
 $name=trim((string)($d['name']??'')); $mobile=preg_replace('/\D/','',(string)($d['mobile']??'')); $email=trim((string)($d['email']??'')); $pass=(string)($d['password']??'');
 if(mb_strlen($name)<2||!preg_match('/^[6-9][0-9]{9}$/',$mobile)||strlen($pass)<10||($email!==''&&!filter_var($email,FILTER_VALIDATE_EMAIL))) out(['error'=>'Enter valid name, Indian mobile, optional email and password (minimum 10 characters).'],422);
 try{$pdo->beginTransaction();$code='JP'.strtoupper(bin2hex(random_bytes(4)));$s=$pdo->prepare('INSERT INTO users(user_code,full_name,mobile,email,password_hash) VALUES(?,?,?,?,?)');$s->execute([$code,$name,$mobile,$email?:null,password_hash($pass,PASSWORD_DEFAULT)]);$id=(int)$pdo->lastInsertId();$pdo->commit();session_regenerate_id(true);$_SESSION=['uid'=>$id,'role'=>'user','csrf'=>bin2hex(random_bytes(32))];out(['ok'=>true,'user'=>['id'=>$id,'user_code'=>$code,'name'=>$name],'csrf'=>csrf()],201);}catch(PDOException $e){if($pdo->inTransaction())$pdo->rollBack();out(['error'=>$e->getCode()==='23000'?'This mobile number is already registered.':'Could not create account.'],409);}
}
if($action==='login'){
 $mobile=preg_replace('/\D/','',(string)($d['mobile']??''));$pass=(string)($d['password']??'');$s=$pdo->prepare('SELECT * FROM users WHERE mobile=?');$s->execute([$mobile]);$u=$s->fetch();if(!$u||!password_verify($pass,$u['password_hash']))out(['error'=>'Incorrect mobile number or password.'],401);session_regenerate_id(true);$_SESSION=['uid'=>(int)$u['id'],'role'=>'user','csrf'=>bin2hex(random_bytes(32))];out(['ok'=>true,'user'=>['id'=>$u['id'],'user_code'=>$u['user_code'],'name'=>$u['full_name']],'csrf'=>csrf()]);
}
if($action==='logout'){$_SESSION=[];session_regenerate_id(true);$_SESSION['csrf']=bin2hex(random_bytes(32));out(['ok'=>true]);}
if($action==='withdraw'){
 $uid=user_required();$amount=filter_var($d['amount']??null,FILTER_VALIDATE_FLOAT);$holder=trim((string)($d['payout_name']??''));$details=trim((string)($d['payout_details']??''));
 if($amount===false||$amount<10000||$amount>1000000||!is_finite((float)$amount)||$holder===''||$details==='')out(['error'=>'Withdrawal must be ₹10,000–₹10,00,000 and payout details are required.'],422);
 try{$pdo->beginTransaction();$s=$pdo->prepare('SELECT balance FROM users WHERE id=? FOR UPDATE');$s->execute([$uid]);$u=$s->fetch();if(!$u||(float)$u['balance']<(float)$amount){$pdo->rollBack();out(['error'=>'Insufficient available wallet balance.'],422);}
 $pdo->prepare('UPDATE users SET balance=balance-? WHERE id=?')->execute([money((float)$amount),$uid]);$code='WD'.strtoupper(bin2hex(random_bytes(5)));$pdo->prepare("INSERT INTO withdrawals(request_code,user_id,amount,payout_name,payout_details,status) VALUES(?,?,?,?,?,'Processing')")->execute([$code,$uid,money((float)$amount),$holder,$details]);$wid=(int)$pdo->lastInsertId();$s=$pdo->prepare('SELECT balance FROM users WHERE id=?');$s->execute([$uid]);$bal=$s->fetchColumn();$pdo->prepare("INSERT INTO wallet_transactions(user_id,withdrawal_id,type,amount,balance_after,reason) VALUES(?,?,'withdrawal_hold',?,?,?)")->execute([$uid,$wid,money((float)$amount),$bal,'Funds reserved for withdrawal '.$code]);$pdo->commit();out(['ok'=>true,'message'=>'Withdrawal submitted. Status: Processing.','request_code'=>$code]);}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();out(['error'=>'Could not submit withdrawal. Please try again.'],500);}
}
out(['error'=>'Unknown action'],404);
