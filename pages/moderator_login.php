<?php
require_once "../tj/base.php";
session_start();

$message="";
if(isset($_REQUEST["moderator_login"])){
    if($_REQUEST["moderator_login"]=="ehyozamon@gmail.com"){
        if($_REQUEST["moderator_password"]=="4919"){
            $_SESSION["authorized"]="ehyozamon@gmail.com";
            header("Location: moderator.php");
        }else{
            $message="Парол ё логин хато ворид карда шуд!";
        }
    }else{
        $message="Парол ё логин хато ворид карда шуд!";
    }
}


?>
<!DOCTYPE html>
<html lang="tg">
<head>
<title>Moderator login</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,7,9,10,chrome=1"> 
	<meta name="keywords" content="login,moderator, add disease, add symptoms, change symptoms, change disease"/>
    <meta name="description" content="Moderator login page">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="robots" content="index, follow">
    
    <meta name="copyright" content="© 2024 Ehyo">
    <meta name="og:title" content="Moderator">
    <meta property="og:description" content="Moderator page"/>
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
    <link rel="stylesheet" href="/css/moderator.css?v<?= time(); ?>"/>
</head>
<body>

    <?=$header;?>
    
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href="/">Ehyo</a></li>
                    <li>Модератор</li>
                </ul>
            </nav>
            
            <div class="moderator_container">
                
                <div class="moderator_info">
                
                    <div class="moderator_image">
                        <div class="moderator_image_wrap">
                            <img src="/images/login.png" class="login"/>
                        </div>
                    </div>    
                    
                    <div class="moderator_text">
                        <div class="moderator_text_wrap">
                            <div class="moderator_text_content">
                                <h1>Авторизатсияи модератор</h1> 
                                <form method="POST" action="moderator_login.php">
                                    <div class="disease_name">
                                        <p style="color: red;"><?=$message;?></p>
                                        <h3>Логин:</h3>
                                        <input type="text" name="moderator_login" minlength="2" maxlength="255" required>
                                        <h3>Калид:</h3>
                                        <input type="password" name="moderator_password" minlength="2" maxlength="255" required>
                                    </div>    
                                    <input type="submit" value="Сабт">
                                </form>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    
    <?=$footer;?>
    
    
	<div class="loaderContainer">
	    <div class="loaderSection">
	        <img alt="loader" src="../images/loader.gif">
	    </div>
	</div>
</body>
<script type="text/javascript" src="/js/jQuery/jquery-3.5.1.min.js"></script>
<script type="text/javascript" src="/js/index.js?v=<?= time(); ?>"></script>
<script type="text/javascript" src="/js/moderator.js?v=<?= time(); ?>"></script>
<script type="text/javascript" src="/js/jQuery/jquery.scrollTo.js"></script>
<script>
    
</script>
</html>