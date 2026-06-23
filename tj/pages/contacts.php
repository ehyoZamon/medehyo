<?php
require_once "../base.php";
/*header("Location: tech_work.php");
exit();*/
?>
<!DOCTYPE html>
<html lang="tg">
<head>
<title>Гирифтани тамос бо Ehyo, маълумот барои тамос</title>
    <?=$head_meta;?>   
    <meta name="keywords" content="тамос бо ehyo, тамос, телефон, почтаи электронии ehyo, суроға, суроғаи ehyo, пайвастшавӣ бо ehyo, мактуб, мактуб ба ehyo, каталоги электронии тиббӣ"/>
    <meta name="description" content="Тамос бо Ehyo ва гирифтани маълумоти зарурӣ оиди он бо почтаи электронӣ, гирифтани тавсияҳо ва маслиҳатҳо, саволу ҷавоб.">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="og:title" content="Тамос бо Ehyo">
    <meta property="og:description" content="Тамос бо Ehyo ва гирифтани маълумоти зарурӣ оиди он бо почтаи электронӣ, гирифтани тавсияҳо ва маслиҳатҳо, саволу ҷавоб."/>
	<meta property="article:author" content="Mirzobakhtiyor Rahmatov" /> 
    <link rel="stylesheet" href="/css/contacts.css?v<?= time(); ?>"/>
</head>
<body>

    <?=$header;?>
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href="/">Ehyo</a></li>
                    <li>Тамос бо мо</li>
                </ul>
            </nav>
            
            <div class="contacts_container">
                <h1>Бо мо тамос гиред</h1>
                <p>
                    Ehyo дар бораи андешаҳо ва фикру мулоҳизаҳои шумо ғамхорӣ мекунад. Мо кӯшиш мекунем, ки ба ҳар як мактуби қабулшуда дар муддати мувофиқ
                    ҷавоб диҳем. Лутфан дар хотир доред, ки ҳама гуна 
                    паёме, ки ба Ehyo фиристода мешавад, мувофиқи <a href="/tj/pages/terms.php" class="simple_link"> қоидаҳо ва шартҳои истифодабарӣ</a>
                    ва <a href="/tj/pages/privacy_policy.php" class="simple_link">сиёсати махфияти</a> Ehyo амалӣ карда мешавад. Ирсоли шумо маънои 
                    розигии шумо ба қоидаҳои моро дорад. Мо наметавонем ба шумо маслиҳати тиббӣ диҳем ё ба саволҳои инфиродии тиббӣ ва
                    фармасевтӣ тавассути почтаи электронӣ ҷавоб диҳем, аммо умедворем, ки шумо дар сайти мо ҷавоб хоҳед ёфт.
                    Почтаи электронӣ табиатан воситаи бехатар ва махфии иртибот буда наметавонад, зеро он тавассути Интернет фиристода 
                    мешавад. Мо кафолат дода наметавонем, ки почтаи электронии шумо ё ҷавоби мо ба он бехатар амалӣ мегардад.
                </p>
                <div class="contacts_wrap">
                    <form method="POST" action="/tj/pages/contacts.php" class="contact_form">
                        <label for="full_name">Номи пурраи Шумо</label><br>
                        <input type="text" min_length="3" max_length="100" name="full_name" id="full_name" required /><br>
                        <label for="email">Почтаи электронӣ</label><br>
                        <input type="email" min_length="5" max_length="100" name="email" id="email" required /><br>
                        <label for="theme">Мавзӯи мактуб</label><br>
                        <input type="text" min_length="3" max_length="100" name="theme" id="theme" required /><br>
                        <label for="comments">Шарҳ</label><br>
                        <textarea name="comments" id="comments" required>
                        </textarea><br>
                        <input type="submit" value="Ирсол кардан">
                    </form>
                    <div>
                        <p>Шумо инчунин метавонед бо мо тавассути маълумоти дар поён овардашуда тамос гиред</p>
                        <div class="other_contacts">
                            <div class="additional_contact">
                                <div class="icon_container">
                                    <img src="/images/icons/c_phone.svg" alt="phone_icon">
                                </div>
                                <div class="c_container">
                                    <p>Телефон:</p>
                                    <a type="tel" href="+992929534800" class="simple_link">+(992)-92-953-4800</a>
                                </div>
                            </div>
                            <div class="additional_contact">
                                <div class="icon_container">
                                    <img src="/images/icons/c_mail.svg" alt="mail_icon">
                                </div>
                                <div class="c_container">
                                    <p>Почтаи электронӣ:</p>
                                    <a type="mail" href="ehyozamon@gmail.com" class="simple_link">ehyozamon@gmail.com</a>
                                </div>
                            </div>
                            <div class="additional_contact">
                                <div class="icon_container">
                                    <img src="/images/icons/c_location.svg" alt="location_icon">
                                </div>
                                <div class="c_container">
                                    <p>Суроға:</p>
                                    <p>хиёбони Исмоили Сомонӣ 6, шаҳри Хуҷанд, Ҷумҳурии Тоҷикистон</p>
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