<?php
function findAllArticles($articles):array{
    $tab = [];
    foreach($articles as $article){
        $tab[]=$article;
    }
    return $tab;
}

function findOneArticle($articles,$id):array{
    foreach($articles as $article){
        if($article["id"] == $id){
            return $article;
        }
    }
    return [];
}