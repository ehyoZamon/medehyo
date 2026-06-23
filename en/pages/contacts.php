<?php
require_once "../base.php";
/*header("Location: tech_work.php");
exit();*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Contact Ehyo - Contact Information</title>
    <?=$head_meta;?>   
    <meta name="keywords" content="contact ehyo, contact us, phone, ehyo email, address, ehyo address, connect with ehyo, email, email ehyo, medical e-catalog"/>
    <meta name="description" content="Contact Ehyo and get necessary information via email, receive recommendations and advice, Q&A.">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="og:title" content="Contact Ehyo">
    <meta property="og:description" content="Contact Ehyo and get necessary information via email, receive recommendations and advice, Q&A."/>
    <meta property="article:author" content="Mirzobakhtiyor Rahmatov" /> 
    <link rel="stylesheet" href="/css/contacts.css?v<?= time(); ?>"/>
</head>
<body>

    <?=$header;?>
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href=/en/>Ehyo</a></li>
                    <li>Contact Us</li>
                </ul>
            </nav>
            
            <div class="contacts_container">
                <h1>Contact Us</h1>
                <p>
                    Ehyo values your thoughts and feedback. We strive to respond to every received message within a reasonable timeframe.
                    Please note that all messages sent to Ehyo are handled in accordance with our <a href="/en/pages/terms.php" class="simple_link">Terms of Use</a>
                    and <a href="/en/pages/privacy_policy.php" class="simple_link">Privacy Policy</a>. Your submission implies your agreement with our rules. 
                    We cannot provide medical advice or answer individual medical and pharmaceutical questions via email, but we hope you'll find answers on our website.
                    Email by nature is not a completely secure and confidential means of communication as it travels through the internet. 
                    We cannot guarantee that your email or our response to it will be handled securely.
                </p>
                <div class="contacts_wrap">
                    <form method="POST" action="/en/pages/contacts.php" class="contact_form">
                        <label for="full_name">Your Full Name</label><br>
                        <input type="text" min_length="3" max_length="100" name="full_name" id="full_name" required /><br>
                        <label for="email">Email Address</label><br>
                        <input type="email" min_length="5" max_length="100" name="email" id="email" required /><br>
                        <label for="theme">Subject</label><br>
                        <input type="text" min_length="3" max_length="100" name="theme" id="theme" required /><br>
                        <label for="comments">Message</label><br>
                        <textarea name="comments" id="comments" required>
                        </textarea><br>
                        <input type="submit" value="Send">
                    </form>
                    <div>
                        <p>You can also contact us using the information below</p>
                        <div class="other_contacts">
                            <div class="additional_contact">
                                <div class="icon_container">
                                    <img src="/images/icons/c_phone.svg" alt="phone_icon">
                                </div>
                                <div class="c_container">
                                    <p>Phone:</p>
                                    <a type="tel" href="+992929534800" class="simple_link">+(992)-92-953-4800</a>
                                </div>
                            </div>
                            <div class="additional_contact">
                                <div class="icon_container">
                                    <img src="/images/icons/c_mail.svg" alt="mail_icon">
                                </div>
                                <div class="c_container">
                                    <p>Email:</p>
                                    <a type="mail" href="ehyozamon@gmail.com" class="simple_link">ehyozamon@gmail.com</a>
                                </div>
                            </div>
                            <div class="additional_contact">
                                <div class="icon_container">
                                    <img src="/images/icons/c_location.svg" alt="location_icon">
                                </div>
                                <div class="c_container">
                                    <p>Address:</p>
                                    <p>6 Ismail Somoni Avenue, Khujand, Republic of Tajikistan</p>
                                </div>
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