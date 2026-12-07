<?php
// Run only from terminal: php backend/create_admin.php
if(PHP_SAPI!=='cli'){http_response_code(403);exit("CLI only\n");}
require __DIR__.'/bootstrap.php';
echo "Create Jit Pay administrator\nUsername: ";$username=trim((string)fgets(STDIN));echo "Password (minimum 14 characters): ";$password=trim((string)fgets(STDIN));if($username===''||strlen($password)<14){fwrite(STDERR,"Username required; password must be at least 14 characters.\n");exit(1);}try{$s=$pdo->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)');$s->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);echo "Admin created. Keep credentials private.\n";}catch(Throwable $e){fwrite(STDERR,"Could not create admin. Username may already exist.\n");exit(1);}
