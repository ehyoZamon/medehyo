<?php
require_once "../base.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Heart Failure</title>
    <?=$head_meta;?>
    <meta name="keywords" content="Heart failure, Heart failure symptoms, habits affecting heart failure, heart failure risk factors, disease, signs, symptoms, habits, risk factors, risk group"/>
    <meta name="description" content="Heart failure: specific symptoms, habits and disease risk factors">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="og:title" content="Heart Failure">
    <meta property="og:description" content="Heart failure: specific symptoms, habits and disease risk factors"/>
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
                    <h1>Symptoms, Habits and Risk Factors of Heart Failure</h1>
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
                                <li><a href="#symptoms">specific symptoms</a></li>
                                <li><a href="#habits">affecting habits</a></li>
                                <li><a href="#risk_group">risk factors</a></li>
                            </ul>
                        </nav>
                    </div>
                    
                    <div class="article_content">
                        <div>
                            <p><b>The text below is for informational purposes only and does not replace medical advice. If you experience symptoms of illness, please consult your doctor!</b></p>
                        </div> 
                        
                        <div id="symptoms" class="article_block">
                            <h2>Symptoms</h2>
                            <p>Symptoms characteristic of the disease:</p>
                            <ul>
                                <li>memory impairment;</li>
                                <li>orthopnea: shortness of breath when lying down requiring sleeping in a sitting or semi-sitting position;</li>
                                <li>coughing;</li>
                                <li>rapid heartbeat;</li>
                                <li>shortness of breath;</li>
                                <li>feeling of irregular heart function (palpitations);</li>
                                <li>quick satiety when eating;</li>
                                <li>loss of balance;</li>
                                <li>heart discomfort;</li>
                                <li>pressure-like or burning pain in the chest, left arm, neck, or shoulder;</li>
                                <li>swelling in the legs;</li>
                                <li>swelling in the hands;</li>
                                <li>swelling of neck veins;</li>
                                <li>fatigue;</li>
                                <li>decreased cognitive function;</li>
                                <li>cold extremities;</li>
                                <li>dizziness.</li>
                            </ul>
                        </div>
                        
                        <div id="habits" class="article_block">
                            <h2>Habits and Lifestyle</h2>
                            <p>Habits and lifestyle factors affecting the disease:</p>
                            <ul>          
                                <li>smoking;</li>
                                <li>alcohol consumption.</li>
                            </ul>
                        </div>
                        
                        <div id="risk_group" class="article_block">
                            <h2>Disease Risk Factors</h2>
                            <p>Risk factors or risk groups for the disease:</p>
                            <ul>          
                                <li>lack of sleep;</li>
                                <li>consumption of fatty foods;</li>
                                <li>consumption of unhealthy foods;</li>
                                <li>frequent exposure to stress.</li>                            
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