<?php

const host = "localhost";
const db = "penjualanHpAbroor";
const user = "root";
const pass = "";

function db(): PDO
{
    static $pdo;
    if (!$pdo) {
        $dsn = "mysql:host=" . host . ";port=3306;dbname=" . db . ";charset=utf8";
        $pdo = new PDO($dsn, user, pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    return $pdo;
}

?>