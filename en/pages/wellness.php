<?php
require_once "../base.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Health Publications and Search</title>
    <?=$head_meta;?>
    <meta name="keywords" content="health, wellness, health publications, medicine, medical publications, articles, article, publication search, list of publications"/>
    <meta name="description" content="List of health publications, search for health publications, publications from A to Z">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov"/>
    <meta name="og:title" content="Health Publications and Search"/>
    <meta property="og:description" content="List of health publications, publication search, publications from A to Z"/>
    <meta property="article:author" content="Mirzobakhtiyor Rahmatov" /> 
	
    <link rel="stylesheet" href="/css/conditions.css?v<?= time(); ?>"/>
    
</head>
<body>
    <?=$header;?>
    
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href=/en/>Ehyo</a></li>
                    <li>Health</li>
                </ul>
            </nav>
            
            <div class="conditions_container">
                <h1>Health Publications Search</h1>
                <div class="gcse-search" style="border-radius: 5px;padding: 0px;"></div>
                <div class="categories">
                    <div class="category_group"> 
                        <h3>Y</h3>
                        <ul>
                            <li><a href="/en/blog/influence-of-yoga.php">Yoga</a></li> 
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>M</h3>
                        <ul>
                            <li><a href="/en/blog/harm-of-tv.php">Television Viewing Standards</a></li>
                            <li><a href="/en/blog/eye-exercises-avetisov.php">Eye Exercises</a></li>
                            <li><a href="/en/blog/morning-exercises-examples.php">Morning Exercises for Strength</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>S</h3>
                        <ul>
                            <li><a href="/en/blog/sleep-positions.php">Sleeping Positions</a></li> 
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