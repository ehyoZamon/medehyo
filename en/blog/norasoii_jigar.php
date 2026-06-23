<?php
require_once "../base.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Liver Failure</title>
    <?=$head_meta;?>
    <meta name="keywords" content="Liver failure, symptoms of liver failure, habits affecting liver failure, risk factors for liver failure, disease, signs, symptoms, habits, risk factors, high-risk group"/>
    <meta name="description" content="Liver Failure: characteristic symptoms, habits and risk factors of the disease">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="og:title" content="Liver Failure">
    <meta property="og:description" content="Liver Failure: characteristic symptoms, habits and risk factors of the disease"/>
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
                    <h1>Symptoms, Habits and Risk Factors of Liver Failure</h1>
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
                            <p><b>The text below is for informational purposes only and does not substitute professional medical advice. If you have symptoms of illness, please consult your doctor!</b></p>
                        </div> 
                        
                        <div id="symptoms" class="article_block">
                            <h2>Symptoms</h2>
                            <p>Symptoms characteristic of the disease:</p>
                            <ul>
                                <li>bleeding: from nose, gums, intestines;</li>
                                <li>memory impairment;</li>
                                <li>insomnia;</li>
                                <li>daytime sleepiness;</li>
                                <li>abdominal swelling;</li>
                                <li>liver enlargement;</li>
                                <li>yellowing of skin and eye whites;</li>
                                <li>spleen enlargement;</li>
                                <li>weight loss;</li>
                                <li>tremors (chills);</li>
                                <li>dry skin;</li>
                                <li>skin itching;</li>
                                <li>heightened sensitivity to smells;</li>
                                <li>loss of appetite;</li>
                                <li>nausea;</li>
                                <li>edema: fluid accumulation in legs;</li>
                                <li>persistent fatigue even with minimal physical activity;</li>
                                <li>difficulty concentrating;</li>
                                <li>vomiting.</li>
                            </ul>
                        </div>
                        
                        <div id="habits" class="article_block">
                            <h2>Habits and Lifestyle</h2>
                            <p>Habits and lifestyle factors affecting the disease:</p>
                            <ul>          
                                <li>smoking;</li>
                                <li>lack of physical activity;</li>
                                <li>prolonged and uncontrolled medication use;</li>
                                <li>excessive alcohol consumption.</li>
                            </ul>
                        </div>
                        
                        <div id="risk_group" class="article_block">
                            <h2>Disease Risk Factors</h2>
                            <p>Factors or high-risk groups for the disease:</p>
                            <ul>          
                                <li>lack of sleep;</li>
                                <li>working with chemicals;</li>
                                <li>consumption of unhealthy food;</li>
                                <li>diabetes;</li>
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