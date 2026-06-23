<?php
require_once "../tj/base.php";
?>
<!DOCTYPE html>
<html lang="tg">
<head>
<title>Ehyo--Error 404</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,7,9,10,chrome=1"> 
	<meta name="keywords" content="error page,404, page not found,error, incorrect search"/>
    <meta name="description" content="Page not found">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="robots" content="index, follow">
    
    <meta name="copyright" content="© 2023 Ehyo">
    <meta name="og:title" content="Ehyo--Error 404">
    <meta property="og:description" content="Page not found"/>
    <meta name="og:image" content="https://www.ehyozamon.com/images/m-logo-400.png"/>
	<meta property="og:image:alt" content="" />
	<meta property="og:site_name" content="Ehyo" /> 
	<meta property="og:type" content="page" />
	<meta property="og:locale" content="tg_TG" />
	<meta property="article:author" content="Mirzobakhtiyor Rahmatov" /> 
	<meta property="article:publisher" content="Ehyo" />
    
    <meta http-equiv="cache-control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <link rel="shortcut icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/apple-touch-icon.png">
    <link rel="stylesheet" media="all" href="/css/index.css?v=<?= time(); ?>"/>
    <link rel="stylesheet" href="/css/error-page.css?v<?= time(); ?>"/>
</head>
<body>

    <?=$header;?>
    
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href="/">Ehyo</a></li>
                    <li>404</li>
                </ul>
            </nav>
            
            <div class="error_container">
                
                <div class="error_info">
                    
                    <div class="error_text">
                        <div class="error_text_wrap">
                            <div class="error_text_content">
                                <h1>Бубахшед! Ҳоло чунин саҳифа дастрас нест.</h1> 
                                <p>
                                    Мо он мундариҷае, ки ҷуста истодаед, пайдо карда натавонистем. Кӯшиш кунед, ки сайти моро ҷустуҷӯ кунед ё ба саҳифаи асосии мо гузаред.
                                </p>
                                <h3>
                                    Статус: 404<br>
                                    Паём: Дарёфт нашудааст
                                </h3>
                            </div>
                        </div>
                    </div>
                    
                    <div class="error_image">
                        <div class="error_image_wrap">
                            <img src="/images/page_not_found.png" class="error"/>
                        </div>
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