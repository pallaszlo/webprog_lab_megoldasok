<?php
// !!! VESZÉLYES MINTA - NE MÁSOLD, CSAK A DEMÓHOZ VAN !!!
// Ez a törlés GET kéréssel (linkkel) működik: delete_get_pelda.php?id=3
//
// Miért rossz?
//  - Egy GET kérést bárki el tud indítani helyetted: egy <img src="...">, egy link, egy
//    előtöltő böngésző vagy egy keresőrobot is. (Próbáld ki a csapda.html megnyitásával!)
//  - A GET-nek nem lehet mellékhatása (nem módosíthat adatot): ezt várja el a HTTP és a böngésző.
// A helyes megoldás: delete.php, amely csak POST kérést fogad el.
require_once 'src/Database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id) {
    Database::getConnection()->prepare('DELETE FROM students WHERE id = :id')->execute([':id' => $id]);
}
echo 'Törölve (GET-tel).';
