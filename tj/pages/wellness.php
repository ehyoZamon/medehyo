<?php
require_once "../base.php";
?>
<!DOCTYPE html>
<html lang="tg">
<head>
<title>Нашрҳои саломатӣ ва ҷустуҷӯи онҳо</title>
    <?=$head_meta;?>
    <meta name="keywords" content="саломатӣ, тандурустӣ, нашрҳои саломатӣ, тиб, нашрҳои тиббӣ, артиклҳо, артикл, ҷустуҷӯи нашр, рӯйхати нашрҳо"/>
    <meta name="description" content="Рӯйхати нашрҳои саломатӣ, ҷустуҷӯи нашрҳои саломатӣ, нашрҳо аз а то я">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov"/>
    <meta name="og:title" content="Нашрҳои саломатӣ ва ҷустуҷӯи онҳо"/>
    <meta property="og:description" content="Рӯйхати нашрҳои саломатӣ, ҷустуҷӯи нашрҳо, нашрҳо аз а то я"/>
    <meta property="article:author" content="Mirzobakhtiyor Rahmatov" /> 
	
    <link rel="stylesheet" href="/css/conditions.css?v<?= time(); ?>"/>
    
</head>
<body>
    <?=$header;?>
    
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href="/">Ehyo</a></li>
                    <li>Саломатӣ</li>
                </ul>
            </nav>
            
            <div class="conditions_container">
                <h1>Ҷустуҷӯи нашрҳои саломатӣ</h1>
                <div class="gcse-search" style="border-radius: 5px;padding: 0px;"></div>
                <div class="categories">
                    <div class="category_group"> 
                        <h3>Й</h3>
                        <ul>
                            <li><a href="/tj/blog/influence-of-yoga.php">Йога</a></li> 
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>М</h3>
                        <ul>
                            <li><a href="/tj/blog/harm-of-tv.php">Меъёри телевизион</a></li>
                            <li><a href="/tj/blog/eye-exercises-avetisov.php">Машқҳо барои чашмон</a></li>
                            <li><a href="/tj/blog/morning-exercises-examples.php">Машқҳои саҳарӣ барои қувват</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>П</h3>
                        <ul>
                            <li><a href="/tj/blog/sleep-positions.php">Позаҳои хоб</a></li> 
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?=$footer;?>
</body>
<script type="text/javascript" src="/js/jQuery/jquery-3.5.1.min.js"></script>
<script type="text/javascript" src="/js/index.js?v=<?= time(); ?>"></script>
</html>