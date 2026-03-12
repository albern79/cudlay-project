<?php

$title = 'My Blog :: about';


$recent_posts = $db->query("SELECT * FROM posts  ORDER BY id DESC LIMIT 3")->findAll();      

include (VIEWS . '/about.tpl.php');
