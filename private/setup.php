<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/store.php';
$name=$argv[1]??'admin';
echo 'Új jelszó (minimum 12 karakter, a terminálban látható): ';
$password=trim(fgets(STDIN));
if(strlen($password)<12 || strlen($password)>72 || !preg_match('/^[a-zA-Z0-9_.-]{1,60}$/',$name)){fwrite(STDERR,"Érvénytelen név vagy jelszóhossz (12–72 bájt).\n");exit(1);}
changeDb(function (&$db) use ($name,$password) {
    $db['user'][0]['felhasznalonev']=$name;
    $db['user'][0]['jelszo']=password_hash($password,PASSWORD_DEFAULT);
});
echo "Adminfiók beállítva.\n";
