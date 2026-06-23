<?php
require_once "../base.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Rhinitis</title>
    <?=$head_meta;?>
    <meta name="keywords" content="Rhinitis, symptoms of Rhinitis, habits affecting Rhinitis, risk factors of Rhinitis, illness, signs, symptoms, habits, risk factors, risk group"/>
    <meta name="description" content="Rhinitis: characteristic symptoms, habits and risk factors of the illness">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="og:title" content="Rhinitis">
    <meta property="og:description" content="Rhinitis: characteristic symptoms, habits and risk factors of the illness"/>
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
                    <h1>Symptoms, Habits and Risk Factors of Rhinitis</h1>
                    <div class="reviewed_by">
                        <div class="author_profile">
                            <img alt="author" class="author_image" src="/images/profiles/mirzobakhtiyor-rahmatov.png"/>
                        </div>
                        <div class="review_info">
                            <p>
                                <span class="review_text">Reviewed by <span class="article_reviewer">Ehyo</span>,<time datetime=""></time></span>
                                <span>Author: <span class="article_author">Mirzobakhtiyor Rahmatov</span></span>  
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
                            <p><b>The text below is for informational purposes only and does not replace medical advice. If you have symptoms of illness, please consult your doctor!</b></p>
                        </div> 
                        
                        <div id="symptoms" class="article_block">
                            <h2>Symptoms</h2>
                            <p>Symptoms characteristic of the illness:</p>
                            <ul>
                                <li>nosebleeds;</li><li>sleep disturbances;</li><li>voice changes;</li><li>redness of the nasal mucosa;</li><li>changes in color of the nasal mucosa: may become whitish or bluish;</li><li>formation of crusts in the nose;</li><li>changes in nose shape;</li><li>throat irritation;</li><li>nasal irritation;</li><li>reduced sense of smell;</li><li>loss of appetite;</li><li>tearing: inflammation of the eye membrane;</li><li>pain in the forehead and bridge of the nose;</li><li>swelling of the nasal mucosa;</li><li>fatigue;</li><li>nasal congestion;</li><li>sneezing;</li><li>nasal discharge (runny nose).</li>
                            </ul>
                        </div>
                        
                        
                        <div id="habits" class="article_block">
                            <h2>Habits and Lifestyle</h2>
                            <p>Habits and lifestyle factors affecting the illness:</p>
                            <ul>          
                                <li>smoking;</li><li>alcohol consumption;</li><li>excessive caffeine intake.</li>
                            </ul>
                        </div>
                        
                        <div id="risk_group" class="article_block">
                            <h2>Illness Risk Factors</h2>
                            <p>Risk factors or risk groups for the illness:</p>
                            <ul>          
                                <li>lack of sleep;</li><li>working with chemicals;</li><li>air pollution in the environment;</li><li>use of beta-blockers or antidepressants, etc.;</li><li>low immunity;</li><li>high stress levels;</li><li>allergies.</li>                            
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