<?php
$head_meta=<<<EOT
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,7,9,10,chrome=1"> 
    <meta name="robots" content="index, follow">
    
    <meta name="copyright" content="© 2024 Ehyo">
    <meta name="og:image" content="/images/ehyo-logo-400.png"/>
    <meta property="og:image:alt" content="" />
    <meta property="og:site_name" content="Ehyo" /> 
    <meta property="og:type" content="page" />
    <meta property="og:locale" content="en_US" />
    <meta property="article:author" content="Mirzobakhtiyor Rahmatov" /> 
    <meta property="article:publisher" content="Ehyo" />
    
    <meta http-equiv="cache-control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <link rel="shortcut icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/apple-touch-icon.png">
    <link rel="stylesheet" media="all" href="/css/index.css?v=<?= time(); ?>"/>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-CHXS9JCNXP"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-CHXS9JCNXP');
    </script>
EOT;

$header=<<<EOT
<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(96020469, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true,
        webvisor:true
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/96020469" style="position:absolute; left:-9999px;" alt="Yandex metrica" /></div></noscript>
<!-- /Yandex.Metrika counter -->
<script async src="https://cse.google.com/cse.js?cx=7051b2e98a3e64d6b">
</script>
    <div class="nav">
        <nav>
            <div class="nav_wrapper desktop">
                <div class="logo_wrap">
                    <a href="/en/">
                        <img src="/images/ehyo-logo-400.png" class="m_logo" alt="ehyo-logo"/>
                    </a>
                </div>
                
                <div class="menu_wrap">
                    <ul class="nav_menu">
                        <li><a href=/en/>Home</a></li>
                        <li><a href="/en/pages/conditions.php">Diseases</a></li>
                        <li style="display: none;"><a href="/en/pages/medicines.php">Medications</a></li>
                        <li><a href="/en/pages/wellness.php">Wellness</a></li>
                        <li><a href="/en/pages/about_us.php">About us</a></li>
                        <li><a href="/en/pages/contacts.php">Contacts</a></li>

                        <li style="display: none;"><a href="/en/pages/chat.php">Find a Doctor</a></li>
                    </ul>
                </div>
    
                <div class="subscribe_and_search">
                    <div class="sub_search_container">
                        <div class="subscribe_container">
                            <div class="subscribe_wrap">
                                <img src="/images/icons/mail.svg" class="subscribe_icon" alt="subscribe_icon"/>
                                <span>SUBSCRIBE</span>
                            </div>
                            
                            <div class="search_form" >
                                <div class="gcse-search" style="border-radius: 5px;"></div>
                            </div>
                            <form style="display: none;" <!-- method="GET" action="tg/pages/search.php" -->>
                                <input type="text" name="query" min_length="1" class="search_query" placeholder="Search on Ehyo" required/>
                                <input type="submit" class="search_button" value="Search"/>
                            </form>
                        </div>
                        <div class="search_container">
                            <img src="/images/icons/search.svg" class="search_icon" alt="search_icon"/>
                            <img src="/images/icons/close.svg" class="close_icon" alt="close_icon"/>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="t_nav_wrapper tablet">
                <div class="t_nav_menu_wrap">
                    <div class="t_nav_menu_container">
                        <div class="t_nav_menu_icons">
                            <div class="t_menu">
                                <img src="/images/icons/hamburger.svg" class="menu_icon" alt="menu_icon"/>
                                <img src="/images/icons/close.svg" class="close_icon" alt="close_icon"/>
                            </div>
                            <div>
                                <img src="/images/icons/search.svg" class="search_icon" alt="search_icon"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="t_subscribe_body">
                    <div class="t_subscribe_container">
                        <div class="t_subscribe_wrap">
                                <img src="/images/icons/mail.svg" class="subscribe_icon" alt="subscribe_icon"/>
                                <span>SUBSCRIBE</span>
                        </div>
                    </div>
                </div>
                <div class="t_logo_wrap">
                    <div class="t_logo_container">
                        <a href="/en/">
                            <img src="/images/ehyo-logo-400.png" class="m_logo" alt="ehyo-logo"/>
                        </a>
                    </div>
                </div>
                <div class="t_menu_list">
                    <div class="t_menu_list_wrap">
                        <div class="gcse-search"></div>
                        <form style="display: none;" <!--class="t_search_form" method="GET" action="tg/pages/search.php"-->>
                            <input type="text" name="query" min_length="1" class="search_query" placeholder="Search on Ehyo" required/>
                            <input type="submit" class="search_button" value="Search"/>
                        </form>
                        <ul class="t_nav_menu">
                            <li><a href=/en/>Home</a></li>
                            <li><a href="/en/pages/conditions.php">Diseases</a></li>
                            <li style="display: none;"><a href="/en/pages/medicines.php">Medications</a></li>
                            <li><a href="/en/pages/wellness.php">Wellness</a></li>
                            <li><a href="/en/pages/about_us.php">About us</a></li>
                            <li><a href="/en/pages/contacts.php">Contacts</a></li>
                            <li style="display: none;"><a href="/en/pages/chat.php">Find a Doctor</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </div>
EOT;

$footer=<<<EOT
<div class="footer_info">
        <div class="footer_info_container">
            <h2 style="font-family: 'Times New Roman';">Ehyo</h2>
            <div class="footer_info_icons">
                <a href="https://instagram.com/ehyozamon" target="_blank"><img src="/images/icons/instagram.svg" alt="instagram" class="instagram_icon"/></a>
                <a href="https://facebook.com/ehyo.en" target="_blank"><img src="/images/icons/facebook.svg" alt="facebook" class="facebook_icon"/></a>
                <a href="https://www.linkedin.com/company/ehyozamon/about" target="_blank"><img src="/images/icons/linkedin.svg" alt="linkedin" class="linkedin_icon"/></a>
                <a href="https://dzen.ru/ehyozamon" target="_blank"><img src="/images/icons/dzen.svg" alt="dzen" class="dzen_icon"/></a>
            </div>
            <div class="newsletter_and_sites">
                <div class="newsletter">
                    <h2>Subscribe to our newsletter.</h2>
                    <p>
                        Fill your inbox with useful content - Ehyo publications, health and wellness tips, amazing facts and more.
                    </p>
                    <form method="POST" class="newsletter_form">
                        <input type="email" max_length="100" min_length="5" placeholder="Enter your email address" name="subscribe_email" class="subscribe_email" required/>
                        <input type="button" name="subcribe_button" id="subscribe_button" class="subscribe_button" value="Subscribe"/> 
                    </form>
                </div>
                <div class="info_sites">
                    <ul class="info_sites_nav">
                        <li><a href="/en/pages/contacts.php">Contact Us</a></li>
                        <li><a href="/en/pages/about_us.php">About Us</a></li>
                        <li><a href="/en/pages/privacy_policy.php">Privacy Policy</a></li>
                        <li><a href="/en/pages/terms.php">Terms of Use</a></li>
                        <li><a href="/en/pages/cookies.php">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <footer>
        <div class="footer_container">
            <div class="footer_logo_container">
                <a href="/en/index.php">
                    <img src="/images/ehyo-logo-400.png" class="f_logo" alt="ehyo-logo"/>
                </a>
            </div>
            <div class="copyright_container">
                <div class="copyright_content">
                    &copy All rights reserved. <br>
                    2023-2024
                </div>
                <div>
                    <a title="Customer reviews of ehyozamon.com" href="https://www.webwiki.com/ehyozamon.com"><img src="https://www.webwiki.com/etc/rating/widget/1404964424/ehyozamon-com-rating-round-150.png" style="width: 50px;" alt="Reviews of ehyozamon.com" /></a>
                </div>
            </div>
        </div>
    </footer>
    <div class="subscription_form">
        <div class="subscription_container">
            <div class="subscription_wrap">
                <img src="/images/icons/close_subscription.svg" alt="exit" class="quit_subscription_form">
                <h2>Subscribe to Ehyo's free newsletter</h2>
                <p>Receive medically approved health tips, news and more directly to your inbox.</p>
                <form method="POST" class="newsletter_form">
                    <input type="email" max_length="100" min_length="5" placeholder="Enter your email address" name="subscribe_email" class="subs_email" required/>
                    <input type="button" name="subcribe_button" id="subs_button" class="subscribe_button" value="Subscribe"/> 
                </form>
                <p>
                    By clicking "Subscribe", I agree to Ehyo's <a href="/en/pages/terms.php">Terms</a> and <a href="/en/pages/privacy_policy.php">Privacy Policy</a> and understand that I may unsubscribe from Ehyo emails at any time.
                </p>
            </div>
        </div>
    </div>
EOT;

/*similar_articles block*/

$xmlFilePath = "similar_articles.xml";
if (file_exists($xmlFilePath)) {
    $xml = simplexml_load_file($xmlFilePath);
    $articles = $xml->xpath('/articleset/article'); // select all article elements in the XML file
    
    $random_articles = array_rand($articles, 3); // select three random article elements
    
    $similar_articles=array();
    foreach ($random_articles as $index) {
        $article = $articles[$index];
        // do something with the selected article element
        $name=$article->name;
        $src=$article->src;
        $href=$article->href;
        $similar_article=array("name"=>$name ,"src"=>$src,"href"=>$href);
        $similar_articles[]=$similar_article;
    }
    
    
    $sim_articles=<<<EOT
    <div class="similar_articles">
        <h2>Publications</h2>
        <div class="similar_articles_container">
            <a href="{$similar_articles[0]['href']}">
                <figure class="similar_article">
                    <img src="{$similar_articles[0]['src']}">
                    <figcaption>{$similar_articles[0]['name']}</figcaption>
                </figure>
            </a>
            <a href="{$similar_articles[1]['href']}">
                <figure class="similar_article">
                    <img src="{$similar_articles[1]['src']}">
                    <figcaption>{$similar_articles[1]['name']}</figcaption>
                </figure>
            </a>
            <a href="{$similar_articles[2]['href']}">
                <figure class="similar_article">
                    <img src="{$similar_articles[2]['src']}">
                    <figcaption>{$similar_articles[2]['name']}</figcaption>
                </figure>
            </a>
        </div>
    </div>
    EOT;
} else {
    $sim_articles="";
}

/*End of similar_articles block*/ 
?>