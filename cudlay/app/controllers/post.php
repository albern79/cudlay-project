<?php
/**
 * @var Db $db
 */


$id = $_GET['id'] ?? 0;

$post = $db->query("SELECT * FROM posts WHERE id = ?", [$id])->findOrFail();



$title = "My Blog :: {$post['title']}";

include (VIEWS . '/post.tpl.php');