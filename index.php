<?php
require_once "./tj/base.php";
?>
<!DOCTYPE html>
<html>
<head>
<title></title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,7,9,10,chrome=1"> 
	<meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="keywords" content=""/>
    <meta name="description" content="">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="robots" content="index, follow">
    
    <meta name="copyright" content="© 2025 AVPGroup">
    <meta name="og:title" content="">
    <meta property="og:description" content=""/>
    <meta name="og:image" content="https://avpgroup.ehyo.tj/images/m-logo-400.png"/>
	<meta property="og:image:alt" content=""/>
	<meta property="og:site_name" content="AVPGroup" /> 
	<meta property="og:type" content="page" />
	<meta property="og:locale" content="ru_RU" />
	<meta property="article:author" content="Mirzobakhtiyor Rahmatov" /> 
	<meta property="article:publisher" content="AVPGroup" />
    
    <meta http-equiv="cache-control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/apple-touch-icon.png">
    <link rel="stylesheet" media="all" href="/css/index.css?v=<?= time(); ?>"/>
    <link rel="stylesheet" media="all" href="/css/main-page.css?v=<?= time(); ?>"/>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-CHXS9JCNXP"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-CHXS9JCNXP');
    </script>
</head>
<body>
    
    <?=$header;?>
    
    <div class="main">
    
    <img src="/images/banner.png" class="site_banner" alt="banner"/>
        <div class="main_container">
            <div class="publications">
                <h2>Нашрҳо<hr></h2>
                
                <div class="top_publications">
                    <div class="top_article" style="background-image: url(../images/articles/dejavu/dejavu.webp)">
                        <a class="top_a_href" href="/tj/blog/dejavu-feel-of-familiarity.php">
                            <div class="first_article">
                                <h3>Дежавю: эффекти дежавю, аломатҳо ва сабабҳо</h3>
                            </div>
                        </a>
                    </div>
                    <div class="top_article" style="background-image: url(../images/articles/healthy-sleep/sleep-office.png)">
                        <a class="top_a_href" href="/tj/blog/healthy-sleep.php">
                            <div>
                                <h3>Хоб: марҳилаҳо, аҳамият ва беҳтаркунии он</h3>
                            </div>
                        </a>
                    </div>
                </div>
                
                <hr>
                
                <div class="top_2_articles">
                    <a href="./tj/blog/depression.php">
                        <div class="image_wrap">
                            <img src="/images/articles/depression/depressed-man_600.png" alt="depressed man"/>
                        </div>
                        <div class="text_wrap">
                            <h3>Депрессия ҳамчун бемории замони муосир</h3>
                        </div>
                    </a>
                    
                    <a href="./tj/blog/high-blood-pressure.php">
                        <div class="image_wrap">
                            <img src="/images/articles/high-pressure/tensionomer_600.png" alt="tensionomer"/>
                        </div>
                        <div class="text_wrap">
                            <h3>Фишори баланд - гипертония: нишонаҳои он, сабабҳо, хатари он, табобат ва пешгирӣ</h3>
                        </div>
                    </a>
                    
                    <a href="./tj/blog/hair-loss-prevention.php">
                        <div class="image_wrap">
                            <img src="/images/articles/hair-loss-prevention/adult-taking-hair-care_600.png" alt="taking hair care"/>
                        </div>
                        <div class="text_wrap">
                            <h3>Алопетсия - рехтани мӯй ва пешгирии он</h3>
                        </div>
                    </a>
                </div>
                
                
                
                
                <h2>Тарзи ҳаёти солим<hr></h2>
                <div class="healthy_life_container">
                <div class="healthy_life">
                     <div class="healthy_life_block">
                        <a class="healthy_life_article" style="background-image: url('/images/articles/influence-of-yoga/yoga.png');" href="./tj/blog/influence-of-yoga.php">
                            <div>
                                <h3>
                                    Йога
                                </h3>
                            </div>
                        </a>
                        
                        <a class="healthy_life_article" href="./tj/blog/sleep-positions.php" style="background-image: url('/images/articles/sleep-poses/sleep-poses.jpg')">
                            <div>
                                <h3>
                                    Позаҳои хоб
                                </h3>
                            </div>
                        </a>
                        
                        <a class="healthy_life_article" href="./tj/blog/harm-of-tv.php" style="background-image: url('/images/articles/harm-of-tv/man-watching-tv.jpg')">
                            <div>
                                <h3>
                                    Меъёри телевизион
                                </h3>
                            </div>
                        </a>
                        
                        <a class="healthy_life_article" href="./tj/blog/eye-exercises-avetisov.php" style="background-image: url('/images/articles/eye-exercises-avetisov/eye-exercises.png')">
                            <div>
                                <h3>
                                    Машқҳои барои чашмон
                                </h3>
                            </div>
                        </a>
                        
                        <a class="healthy_life_article" href="./tj/blog/morning-exercises-examples.php" style="background-image: url('/images/articles/morning-exercises-examples/well-being.png')">
                            <div>
                                <h3>
                                    Машқҳои саҳарӣ барои қувват                    
                                </h3>
                            </div>
                        </a>
                     </div>
                </div>
                </div>
                
                <h2>Бемориҳо<hr></h2>
                <div class="conditions_grid">              
                <div class="conditions_container">
                    <div class="conditions">
                        <div class="conditions_block conditions_block1">
                            <div class="condition">
                                <a href="./tj/blog/acne.php"><font>&#8594; </font>Акне</a>
                            </div>
                            <div class="condition">
                                <a href="./tj/blog/arrhythmia.php"><font>&#8594; </font>Аритмия</a>                            
                            </div>
                            <div class="condition">
                                <a href="./tj/blog/bronch-astma.php"><font>&#8594; </font>Астмаи бронхӣ</a>
                            </div>
                            <div class="condition">
                                <a href="./tj/blog/cataracta.php"><font>&#8594; </font>Катаракта</a>
                            </div>
                        </div>
                        
                        <div class="conditions_block conditions_block2">
                            <div class="condition">
                                <a href="./tj/blog/conjunctivitis.php"><font>&#8594; </font>Конъюнктивит</a>
                            </div>
                            <div class="condition">
                                <a href="./tj/blog/glaukoma.php"><font>&#8594; </font>Глаукома</a>                            
                            </div>
                            <div class="condition">
                                <a href="./tj/blog/miocardial-infarction.php"><font>&#8594; </font>Инфаркти миокард</a>
                            </div>
                            <div class="condition">
                                <a href="./tj/blog/otoskleroz.php"><font>&#8594; </font>Отосклероз</a>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                
                <h2 style="display: none;">Маҳсулот ва доруҳо<hr></h2>
                <div style="display: none;" class="medicines_grid">
                    <div class="medicines_container">
                        <div class="medicines">
                            <div class="medicines_block">
                                <a href="#" class="medicine">
                                    <figure>
                                        <img src="./images/articles/pills/romashka.png">
                                        <figcaption>Бобуна</figcaption>
                                    </figure>
                                </a>
                                
                                <a href="#" class="medicine">
                                    <figure>
                                        <img src="./images/articles/pills/capoten.png">
                                        <figcaption>Капотен</figcaption>
                                    </figure>
                                </a>
                                <a href="#" class="medicine">
                                    <figure>
                                        <img src="./images/articles/pills/ortophen.png">
                                        <figcaption>Ортофен</figcaption>
                                    </figure>
                                </a>
                                
                                <a href="#" class="medicine">
                                    <figure>
                                        <img src="./images/articles/pills/paracetamol.png">
                                        <figcaption>Парасетамол</figcaption>
                                    </figure>
                                </a>
                                <a href="./tj/blog/medicines/captopril.php" class="medicine">
                                    <figure>
                                        <img src="./images/articles/pills/captopril.png">
                                        <figcaption>Каптоприл</figcaption>
                                    </figure>
                                </a>
                            </div>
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