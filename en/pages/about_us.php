<?php
require_once "../base.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>About Us - Ehyo</title>
    <?=$head_meta;?>
    <meta name="keywords" content="about ehyo, about us, our team, ehyo information, ehyo, who we are, our group, what we do, what ehyo does, medical e-catalog"/>
    <meta name="description" content="About Ehyo - who we are, what we do, and what is Ehyo?">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="og:title" content="About Us - Ehyo">
    <meta property="og:description" content="About Ehyo - who we are, what we do, and what is Ehyo?"/>
    <meta property="article:author" content="Mirzobakhtiyor Rahmatov" /> 
    
    <link rel="stylesheet" href="/css/about_us.css?v<?= time(); ?>"/>
    
</head>
<body>
    <?=$header;?>
    
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href=/en/>Ehyo</a></li>
                    <li>About Us - Ehyo</li>
                </ul>
            </nav>
            
            <div class="about_us_container">
                <h1>About Us</h1>
                <p>
                    Journey with us as your trusted guide into the world of health and wellness.<br> 
                    Your wellbeing profoundly impacts every aspect of your life and motivates you to achieve and maintain good health. 
                    We're here to support, guide, and inspire you at every step of your unique health journey.<br>
                    Through clarity and experience, we're knowledgeable about gathering complex medical information and offer you a personalized experience tailored to your needs. 
                    Our goal is to empower you to make informed decisions that enhance your wellbeing and that of your loved ones.<br>
                    Ehyo comprehensively examines all aspects of physical and mental health with personality in mind, presenting lifestyle approaches honestly and objectively.
                    In everything we do, from our personal perspective to our commitment to information diversity, you'll feel our genuine support.<br>
                    We invite you to explore Ehyo's extensive resources, including our health and wellness library, information, programs, podcasts, and support communities. 
                    Together, we can help you achieve your health and wellness goals.<br>
                    <br>
                    Thank you for being part of the Ehyo community. We're honored to serve you on your educational journey.<br>
                    <br>
                    With respect,<br>
                    The Ehyo Team
                </p>
                
                <div class="about_us_info">
                    <div class="about_us_image">
                        <div class="about_us_image_wrap">
                            <img src="/images/team.png" class="team_image"/>
                        </div>
                    </div>
                    
                    <div class="about_us_text">
                        <div class="about_us_text_wrap">
                            <div class="about_us_text_content">
                                <h2>About Our Team</h2> 
                                <p>
                                    The creation of this website and its continued success stands as testament to our team's endless dedication. Their work began with the simple desire to positively impact people's lives. 
                                    In 2022, they embarked on a mission to create an educational website for students. They continued their work, expanding their scope to include a platform for disseminating valuable medical information.
                                    The Ehyo team, consisting of web developers, doctors, volunteers, and editors, continues striving to empower our community through knowledge and support.
                                </p>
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