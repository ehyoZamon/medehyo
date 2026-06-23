<?php
require_once "../base.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Cataract - Causes, Symptoms, Treatment and Prevention</title>
    <?=$head_meta;?>
    <meta name="keywords" content="cataract, eye disease, clouding of the eye, cataract disease, illness, blurred vision, eye, eye pain"/>
    <meta name="description" content="Cataract - causes, symptoms, treatment and prevention of the disease">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    
    <meta name="og:title" content="Cataract - Causes, Symptoms, Treatment and Prevention">
    <meta property="og:description" content="Cataract - causes, symptoms, treatment and prevention of the disease"/>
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
                    <h1>Cataract - Causes, Symptoms, Treatment and Prevention</h1>
                    <div class="reviewed_by">
                        <div class="author_profile">
                            <img alt="author" class="author_image" src="/images/profiles/mirzobakhtiyor-rahmatov.png"/>
                        </div>
                        <div class="review_info">
                            <p>
                                <span class="review_text">Reviewed by <span class="article_reviewer">Ehyo</span>,<time datetime="2024-01-20"> January 20, 2024</time></span>
                                <span>Author: <span class="article_author">Mirzobakhtiyor Rahmatov</span></span>  
                            </p>
                        </div>
                    </div>
                    
                    <div class="inner_navigation">
                        <nav>
                            <ul>
                                <li><a href="#symptoms">symptoms</a></li>
                                <li><a href="#treatment">treatment</a></li>
                                <li><a href="#profylaxis">prevention</a></li>
                            </ul>
                        </nav>
                    </div>
                    
                    <div class="article_content">
                        <figure class="license_figure ">
                            <img src="/images/articles/cataracta/cataracta.jpg" class="wide_image" alt="cataract">
                        </figure>
                        
                        <div>
                            <p><b>The text below is for informational purposes only and does not replace medical advice. If you have symptoms of illness, please consult your doctor!</b></p>
                            <p>
                                A cataract is the clouding of the eye's natural lens, the transparent lens located at the front of the eye. The lens is responsible for focusing light onto the retina, 
                                which is located at the back of the eye. When the lens becomes cloudy, it cannot focus light properly and vision deteriorates. Cataracts are the most common eye disease 
                                in people over 65 years of age.
                            </p>
                        </div> 
                        
                        <div id="symptoms" class="article_block">
                            <h2>Symptoms</h2>
                            <ul>
                                <li>Blurred vision;</li>
                                <li>Objects appear foggy or unclear;</li>
                                <li>Difficulty reading or driving at night;</li>
                                <li>Double vision in one eye;</li>
                                <li>Seeing halos around light sources;</li>
                                <li>Increased sensitivity to light.</li>
                            </ul>
                        </div>
                        
                        <div id="treatment" class="article_block">
                            <h2>Treatment</h2>
                            <p>
                                The only treatment for cataracts is surgery. During the procedure, the cloudy lens (crystalline lens) is removed and replaced with an artificial lens. 
                                The surgery is typically successful and improves vision.
                            </p>
                        </div>
                        
                        <div id="profylaxis" class="article_block">
                            <h2>Prevention</h2>
                            <p>To prevent cataracts, it's important to:</p>
                            <ul>
                                <li>Protect eyes from sunlight;</li>
                                <li>Avoid smoking;</li>
                                <li>Limit alcohol consumption;</li>
                                <li>Take daily multivitamins containing vitamin C, E and zinc;</li>
                                <li>Have regular eye exams with an ophthalmologist.</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="share_article">
                        <div class="share_text">
                            <p>Share this article</p>
                        </div>
                        <!-- AddToAny BEGIN -->
                        <div class="share_icons">
                            <a href="https://www.addtoany.com/share#url=https%3A%2F%2Fehyozamon.com%2Fen%2Fblog%2Farticle.php&amp;title=" target="_blank"><img src="/images/icons/share/share.svg" alt="share icon" class="share_icon"></a>
                            <a href="https://www.addtoany.com/add_to/facebook?linkurl=https%3A%2F%2Fehyozamon.com%2Fen%2Fblog%2Farticle.php&amp;linkname=" target="_blank"><img src="/images/icons/share/facebook.svg" alt="facebook icon" class="share_icon"></a>
                            <a href="https://www.addtoany.com/add_to/email?linkurl=https%3A%2F%2Fehyozamon.com%2Fen%2Fblog%2Farticle.php&amp;linkname=" target="_blank"><img src="/images/icons/share/email.svg" alt="email icon" class="share_icon"></a>
                            <a href="https://www.addtoany.com/add_to/linkedin?linkurl=https%3A%2F%2Fehyozamon.com%2Fen%2Fblog%2Farticle.php&amp;linkname=" target="_blank"><img src="/images/icons/share/linkedin.svg" alt="linkedin icon" class="share_icon"></a>
                            <a href="https://www.addtoany.com/add_to/telegram?linkurl=https%3A%2F%2Fehyozamon.com%2Fen%2Fblog%2Farticle.php&amp;linkname=" target="_blank"><img src="/images/icons/share/telegram.svg" alt="telegram icon" class="share_icon"></a>
                            <a href="https://www.addtoany.com/add_to/x?linkurl=https%3A%2F%2Fehyozamon.com%2Fen%2Fblog%2Farticle.php&amp;linkname=" target="_blank"><img src="/images/icons/share/x.svg" alt="twitter icon" class="share_icon"></a>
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