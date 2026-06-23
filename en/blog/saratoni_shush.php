<?php
require_once "../base.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lung Cancer</title>
    <?=$head_meta;?>
    <meta name="keywords" content="Lung cancer, symptoms of lung cancer, habits affecting lung cancer, risk factors for lung cancer, disease, signs, symptoms, habits, risk factors, high-risk group"/>
    <meta name="description" content="Lung Cancer: specific symptoms, habits, and risk factors of the disease">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="og:title" content="Lung Cancer">
    <meta property="og:description" content="Lung Cancer: specific symptoms, habits, and risk factors of the disease"/>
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
                    <h1>Symptoms, Habits, and Risk Factors of Lung Cancer</h1>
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
                            <p><b>The text below is for informational purposes only and does not replace medical advice. If you experience symptoms of the disease, please consult your doctor!</b></p>
                        </div> 
                        
                        <div id="symptoms" class="article_block">
                            <h2>Symptoms</h2>
                            <p>Symptoms specific to the disease:</p>
                            <ul>
                                <li>hoarseness;</li><li>swelling of lymph nodes in the neck;</li><li>weight loss;</li><li>chronic fever;</li><li>prolonged cough (more than 2-3 weeks);</li><li>shortness of breath;</li><li>feeling of insufficient air;</li><li>reduced chest movement;</li><li>loss of appetite;</li><li>shoulder pain;</li><li>dull chest pain;</li><li>swelling of the chest;</li><li>swelling in the face or neck;</li><li>fatigue;</li><li>reduced endurance during physical activity;</li><li>pale skin;</li><li>cyanosis;</li><li>coughing up blood (hemoptysis).</li>
                            </ul>
                        </div>
                        
                        
                        <div id="habits" class="article_block">
                            <h2>Habits and Lifestyle</h2>
                            <p>Habits and lifestyle factors affecting the disease:</p>
                            <ul>          
                                <li>smoking;</li><li>alcohol consumption;</li><li>excessive intake of processed foods such as sugar and caffeine.</li>
                            </ul>
                        </div>
                        
                        <div id="risk_group" class="article_block">
                            <h2>Disease Risk Factors</h2>
                            <p>Risk factors or high-risk groups for the disease:</p>
                            <ul>          
                                <li>radiation therapy near the chest area;</li><li>exposure to carcinogenic substances;</li><li>asbestos exposure;</li><li>sedentary lifestyle;</li><li>environmental air pollution;</li><li>high levels of radon gas in the air.</li>                            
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