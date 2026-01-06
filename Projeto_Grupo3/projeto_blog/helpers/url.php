<?php 
include_once "templates/header.php";
include_once "data/posts.php";

?>


<?php
function getURL($post){
    return "https://localhost/projeto_blog/" . $post;
}