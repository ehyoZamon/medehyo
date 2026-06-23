<?php
require_once "../base.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Macular Degeneration</title>
    <?=$head_meta;?>
    <meta name="keywords" content="Macular Degeneration, Macular Degeneration symptoms, habits affecting Macular Degeneration, Macular Degeneration risk factors, disease, signs, symptoms, habits, risk factors, risk group"/>
    <meta name="description" content="Macular Degeneration: characteristic symptoms, habits and risk factors of the disease">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="og:title" content="Macular Degeneration">
    <meta property="og:description" content="Macular Degeneration: characteristic symptoms, habits and risk factors of the disease"/>
    <link rel="stylesheet" href="/css/article-main.css?v<?= time(); ?>"/>
</head>

<body>
    <?=$header;?>
    
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href=/en/>Ehyo</a></li>
                    <li>Publications</li>
                </ul>
            </nav>
            
            <div class="article_container">
                <div class="article">
                    <h1>Symptoms, Habits and Risk Factors of Macular Degeneration</h1>
                    <div class="reviewed_by">
                        <div class="author_profile">
                            <img alt="author" class="author_image" src="/images/profiles/mirzobakhtiyor-rahmatov.png"/>
                        </div>
                        <div class="review_info">
                            <p>
                                <span class="review_text">Reviewed by <span class="article_reviewer">Ehyo</span>,<time datetime=""></time></span>
                                <span>Author: <span class="article_author">Mirzobakhtiyor Rakhmatov</span></span>  
                            </p>
                        </div>
                    </div>
                    
                    <div class="inner_navigation">
                        <nav>
                            <ul>
                                <li><a href="#symptoms">characteristic symptoms</a></li>
                                <li><a href="#habits">affecting habits</a></li>
                                <li><a href="#risk_group">risk factors</a></li>
                            </ul>
                        </nav>
                    </div>
                    
                    <div class="article_content">
                        <div>
                            <p><b>The text below is for informational purposes only and does not replace medical advice. If you have symptoms of the disease, please consult your doctor!</b></p>
                        </div> 
                        
                        <div id="symptoms" class="article_block">
                            <h2>Symptoms</h2>
                            <p>Symptoms characteristic of the disease:</p>
                            <ul>
                                <li>Flashing lights or spots in vision;</li>
                                <li>Changes in color brightness: colors may appear less vibrant and dull;</li>
                                <li>Yellow or yellowish-white deposits in the retina;</li>
                                <li>Accumulation of melanin in the retina;</li>
                                <li>Difficulty seeing at night;</li>
                                <li>Trouble distinguishing objects against similar colored backgrounds;</li>
                                <li>Sensitivity to light;</li>
                                <li>Blurred or distorted vision: for example, circles may appear oval-shaped;</li>
                                <li>Decreased vision;</li>
                                <li>Difficulty reading.</li>
                            </ul>
                        </div>
                        
                        <div id="habits" class="article_block">
                            <h2>Habits and Lifestyle</h2>
                            <p>Habits and lifestyle factors affecting the disease:</p>
                            <ul>          
                                <li>Smoking;</li>
                                <li>Alcohol consumption.</li>
                            </ul>
                        </div>
                        
                        <div id="risk_group" class="article_block">
                            <h2>Disease Risk Factors</h2>
                            <p>Risk factors or at-risk groups for the disease:</p>
                            <ul>          
                                <li>Lack of sleep;</li>
                                <li>High blood pressure;</li>
                                <li>Sun exposure to eyes;</li>
                                <li>Sedentary lifestyle;</li>
                                <li>Consumption of fatty foods;</li>
                                <li>Low intake of antioxidant-rich foods.</li>                            
                            </ul>
                        </div>
                    </div>
                    
                    <div class="share_article">
                        <div class="share_text">
                            <p>Share this article</p>
                        </div>
                        <!-- AddToAny BEGIN -->
                        <div class="share_icons">
                            <a href="https://www.addtoany.com/share#url=https%3A%2F%2Fehyozamon.com%2Ftj%2Fblog%2Farticle.php&amp;title=" target="_blank"><img src="/images/icons/share/share.svg" alt="share icon" class="share_icon"></a>
                            <a href="https://www.addtoany.com/add_to/facebook?linkurl=https%3A%2F%2Fehyozamon.com%2Ftj%2Fblog%2Farticle.php&amp;linkname=" target="_blank"><img src="/images/icons/share/facebook.svg" alt="facebook icon" class="share_icon"></a>
                            <a href="https://www.addtoany.com/add_to/email?linkurl=https%3A%2F%2Fehyozamon.com%2Ftj%2Fblog%2Farticle.php&amp;linkname=" target="_blank"><img src="/images/icons/share/email.svg" alt="email icon" class="share_icon"></a>
                            <a href="https://www.addtoany.com/add_to/linkedin?linkurl=https%3A%2F%2Fehyozamon.com%2Ftj%2Fblog%2Farticle.php&amp;linkname=" target="_blank"><img src="/images/icons/share/linkedin.svg" alt="linkedin icon" class="share_icon"></a>
                            <a href="https://www.addtoany.com/add_to/telegram?linkurl=https%3A%2F%2Fehyozamon.com%2Ftj%2Fblog%2Farticle.php&amp;linkname=" target="_blank"><img src="/images/icons/share/telegram.svg" alt="telegram icon" class="share_icon"></a>
                            <a href="https://www.addtoany.com/add_to/x?linkurl=https%3A%2F%2Fehyozamon.com%2Ftj%2Fblog%2Farticle.php&amp;linkname=" target="_blank"><img src="/images/icons/share/x.svg" alt="twitter icon" class="share_icon"></a>
                        </div>
                        <!-- AddToAny END -->
                    </div>
                </div>
                
                <?=$sim_articles;?> 
            </div>
        </div>
    </div>
    
    <?=$footer;?>
</body>
<script type="text/javascript" src="/js/jQuery/jquery-3.5.1.min.js"></script>
<script type="text/javascript" src="/js/index.js?v=<?= time(); ?>"></script>
</html>