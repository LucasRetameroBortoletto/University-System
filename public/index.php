<?php
session_start();

require_once __DIR__ . '/autoload.php';
 //O autload é ativado sempre que algo é instanciado, ou quando o php nao sabe onde esta aquela classe no codigo, neste caso como COre foi instanciado o propio autoload chama o arquivo correspondente

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$c = new Core();