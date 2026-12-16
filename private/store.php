<?php
// A teljes adatbázis nem kerül a böngészőbe. A lock a teljes módosítás alatt él.
const DB = __DIR__ . '/db.json';
function readDb(): array {
    $raw = file_get_contents(DB);
    if ($raw === false) throw new RuntimeException('Az adatbázis nem olvasható.');
    return json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
}
function changeDb(callable $change): void {
    $lock = fopen(DB . '.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX)) throw new RuntimeException('Az adatbázis zárolása sikertelen.');
    $tmp = null;
    try {
        $db = readDb();
        $change($db);
        $tmp = tempnam(__DIR__, 'db-');
        if (!$tmp || file_put_contents($tmp, json_encode($db, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)) === false || !rename($tmp, DB)) throw new RuntimeException('A mentés sikertelen.');
    } finally {
        if ($tmp && is_file($tmp)) unlink($tmp);
        flock($lock, LOCK_UN); fclose($lock);
    }
}
function findRow(array $rows, string $key, int $id): ?array {
    foreach ($rows as $row) if ((int)$row[$key] === $id) return $row;
    return null;
}
function nextId(array $rows, string $key): int { return max([0, ...array_column($rows, $key)]) + 1; }
function upsert(array &$rows, string $key, array $row): void {
    foreach ($rows as $i => $old) if ($old[$key] === $row[$key]) { $rows[$i] = $row; return; }
    $rows[] = $row;
}
function removeRows(array &$rows, string $key, int $id): void {
    $rows = array_values(array_filter($rows, fn($r) => (int)$r[$key] !== $id));
}
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function nameOf(array $r, string $prefix): string { return trim($r[$prefix.'_vezeteknev'].' '.$r[$prefix.'_keresztnev']); }
function requireRow(array $rows, string $key, int $id): array {
    return findRow($rows,$key,$id) ?? throw new InvalidArgumentException('A kiválasztott rekord nem található.');
}
function publicData(array $db): array {
    // Kizárólag kifejezetten nyilvános mezők: sem hash, sem felhasználóazonosító.
    $articles = array_map(fn($a)=>array_intersect_key($a,array_flip(['cikk_id','cim','rovid_leiras','cikk_tartalom','letrehozas_ideje','versenyfotok'])), $db['cikk']);
    $results = [];
    foreach ($db['eredmenyek'] as $r) {
        $s=findRow($db['diakok'],'diak_id',$r['diak_id']); $v=findRow($db['versenyek'],'verseny_id',$r['verseny_id']); $y=findRow($db['tanev'],'tanev_id',$r['tanev_id']);
        if (!$s || !$v || !$y) continue;
        $teachers=[];
        foreach ($db['tanar_felkeszit_eredmeny'] as $link) if ($link['eredmeny_id']===$r['eredmeny_id']) {
            $t=findRow($db['tanarok'],'tanar_id',$link['tanar_id']); if($t) $teachers[]=['id'=>$t['tanar_id'],'nev'=>nameOf($t,'tanar'),'foto'=>$t['profilkep']];
        }
        $levels=[]; foreach(['lokalis'=>'Helyi','regionalis'=>'Regionális','orszagos'=>'Országos','nemzetkozi'=>'Nemzetközi'] as $k=>$label) if(!empty($v[$k]))$levels[]=$label;
        $results[]=['id'=>$r['eredmeny_id'],'diak_id'=>$s['diak_id'],'nev'=>nameOf($s,'diak'),'foto'=>$s['foto_url'],'verseny'=>$v['verseny_neve'],'kategoria'=>implode(', ',$levels),'tanev'=>$y['megnevezes'],'osztaly'=>$r['osztaly']??'','eredmeny'=>$r['konkret_eredmeny'],'datum'=>$r['datum']??'','feature'=>$r['feature']??false,'cikk_id'=>$r['cikk_id'],'tanarok'=>$teachers];
    }
    return ['beallitasok'=>$db['beallitasok'][0],'eredmenyek'=>$results,'cikkek'=>$articles];
}
