<?php

use Illuminate\Support\Facades\DB;

$produtos0 = DB::select("SELECT * FROM produtos > WHERE preco > 100");
$produtos1 = DB::selectOne("SELECT * FROM produtos > WHERE id = ?" [$id]);
$produtos2 = DB::insert("INSERT INTO produtos (id, nome, preco) VALUES (?, ?, ?)",
[$id, $nome, $preco]);
$produtos3 = DB::update("UPDATE");
$produtos4 = DB::delete("DELETE");

$geral = DB::statement("ALTER TABLE | CREATE TABLE | DROP TABLE");



?>