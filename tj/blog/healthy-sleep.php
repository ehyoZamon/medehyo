<?php
require_once "../base.php";
/*header("Location: tech_work.php");
exit();*/
?>
<!DOCTYPE html>
<html lang="tg">
<head>
<title>Хоб: марҳилаҳо, аҳамият ва беҳтаркунии он</title>
    <?=$head_meta;?>
    <meta name="keywords" content="хоб, хобкунӣ, аҳамияти хоб, таъсири хоб,марҳилаҳои хоб, функсияҳои хоб, беҳтар кардани хоб"/>
    <meta name="description" content="Маълумоти мухтасар дар бораи хоб: аҳамият, функсияҳо, марҳилаҳо, роҳҳои беҳтаркунии хоб">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    
    <meta name="og:title" content="Хоб: марҳилаҳо, аҳамият ва беҳтаркунии он">
    <meta property="og:description" content="Маълумоти мухтасар дар бораи хоб: аҳамият, функсияҳо, марҳилаҳо, роҳҳои беҳтаркунии хоб"/>
    <meta property="article:author" content="Mirzobakhtiyor Rahmatov" /> 
	
    <link rel="stylesheet" href="/css/article-main.css?v<?= time(); ?>"/>
    </head>
<body>
    <?=$header;?>
    
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href="/">Ehyo</a></li>
                    <li>Нашрҳо</li>
                </ul>
            </nav>
            
            <div class="article_container">
                <div class="article">
                    <h1>Хоб: марҳилаҳо, аҳамият ва беҳтаркунии он</h1>
                    <div class="reviewed_by">
                        <div class="author_profile">
                            <img alt="author" class="author_image" src="/images/profiles/mirzobakhtiyor-rahmatov.png"/>
                        </div>
                        <div class="review_info">
                            <p>
                                <span class="review_text">Тафтиш шудааст аз тарафи <span class="article_reviewer">Ehyo</span>,<time datetime="2023-12-04"> 20 декабри 2023</time></span>
                                <span>Муаллиф: <span class="article_author">Мирзобахтиёр Раҳматов</span></span>  
                            </p>
                        </div>
                    </div>
                    
                    <div class="inner_navigation">
                        <nav>
                            <ul>
                                <li><a href="#sleep_functions">Функсияҳо</a></li>
                                <li><a href="#episodes">Марҳилаҳои хоб</a></li>
                                <li><a href="#day_sleep">Хоби рӯзона</a></li>
                                <li><a href="#treatment">Танзим ва беҳтаркунӣ</a></li>
                            </ul>
                        </nav>
                    </div>
                    
                    <div class="article_content">
                        <img src="/images/articles/healthy-sleep/sleep-office.png" class="wide_image" alt="depressed man">
                        <div>
                            <p>
                                Инсон тақрибан сеяки умри худро дар хоб мегузаронад, бинобар ин, ба ин қисми ҳаёти мо диққати ҷиддӣ додан лозим аст, то хоб солим ва дуруст бошад.
                                Хоби хуб ҷузъи ҷудонашавандаи тарзи ҳаёти солим мебошад. Дар ин вақт як қатор гормонҳои муҳим истеҳсол мешаванд, барқарорсозии бофтаҳо ва пур 
                                кардани энергия ба амал меояд. Бо вуҷуди ин, дар ҷаҳони муосир, шумораи бештари одамон бо мушкилоти хоб дучор мешаванд, ки ба некӯаҳволии
                                ҷисмонӣ ва равонии онҳо таъсири манфӣ мерасонад. Барои гирифтани фоидаи бештар аз хоби худ, назорат кардани сифат ва давомнокии он муҳим аст.
                            </p>
                        </div> 
                        
                        <div id="sleep_functions" class="article_block">
                            <h2>Функсияҳои хоб</h2>
                            <p>Хоб 3 функсияи асосиро иҷро мекунад:</p>
                            <ol>
                                <li>Муҳимтар аз ҳама барқароршавӣ аст. Майна аз токсинҳо ва партовҳои мубодилаи ҷамъшуда тоза карда мешавад (зиёдатии онҳо боиси бемориҳои
                                асабӣ, аз қабили бемории Альцгеймер мегардад).</li>
                                <li>Ташаккули метаболизми солим. Тадқиқотҳои сершумори тиббӣ исбот карданд, ки агар шумо дар як шабонарӯз камтар аз ҳашт соат хоб кунед,
                                энергияи организм на аз чарб, балки аз карбогидратҳо ва сафедаҳо гирифта мешавад. Ин ба оқибатҳои манфӣ — афзоиши вазн ва аз даст
                                додани мушакҳо оварда мерасонад. Инчунин, норасоии хоб ба афзоиши инсулин дар хун таҳдид мекунад, ки боиси рушди диабети қанд ва бемориҳои дил мегардад.</li>
                                <li>Тақвияти хотираи дарозмуддат. Хоби кӯтоҳмуддат (е фосилавӣ) ба қобилияти ташаккули хотира — ҳам ҷисмонӣ ва ҳам эмотсионалӣ халал мерасонад.</li>
                            </ol>
                        </div>
                        
                        
                        <div class="article_block" id="episodes">
                            <h2>Дар як шабонарӯз чанд соат хоб кардан лозим?</h2>
                            <p> 
                                Хоб ду марҳиларо дар бар мегирад: суст ва тез. Марҳилаи хоби суст фавран пас аз хоб ба амал меояд ва тақрибан 90 дақиқа давом мекунад. Бадан истироҳат мекунад, 
                                чашмонатон ором мешаванд, шумо истироҳат мекунед.
                            </p>
                            <p>
                                Марҳилаи хоби тез пас аз хоби суст меояд ва 10-20 дақиқа давом мекунад. Ҳарорати бадан ва фишор баланд мешавад. Бадан бе ҳаракат аст.
                                Гавҳаракҳои чашм дар зери пилкҳои пӯшида ҳаракатҳои даврӣ мекунанд. Майна фаъолона кор мекунад-мо хоб мебинем.
                            </p>
                            
                            <p>
                                Ин ду марҳила бо ҳамдигар иваз мешаванд. Бо хоби дарозмуддати солим, шахс панҷ давраи пурраро аз
                                сар мегузаронад. Хоби суст тадриҷан кам мешавад ва хоби зуд зиед мешавад (аз 5 дақиқа то як соат).
                            </p>
                            <p>
                                Олимон исбот кардаанд, ки барои калонсолони солим тақрибан ҳашт соат хоб кардан мувофиқи мақсад аст: 5 давра аз 100 дақиқа (5x100/60=8).
                                Хоб аз синну сол низ вобаста аст. Чӣ қадаре ки одам хурдтар бошад, барои афзоиш ва таъмири бофтаҳо вақти зиёдтар лозим аст. Кӯдакони навзод беш аз ним рӯз хоб мекунанд ва одамони синну солашон калон камтар хоб мекунанд.
                            </p>
                        </div>
                        
                        <div class="article_block" id="symptoms">
                            <h2>Оё хоби рӯзона фоиданок аст?</h2>
                            <p>
                                Стереотип, ки хоби рӯзона танҳо барои кӯдакони хурдсол аст, ба воқеият мувофиқат намекунад. Истироҳати кӯтоҳмуддат аз соати 13.00 то 16.00 хотираро беҳтар мекунад (маълумотро аз хотираи кӯтоҳмуддат ба дарозмуддат интиқол медиҳад),
                                эҷодкорӣ ва қобилияти омӯзишро беҳтар мекунад, ба организм дар муқовимат бо стресс ва рӯҳбаландӣ кӯмак мекунад.
                            </p>
                            
                            <p>
                                Идеалӣ, 10-20 дақиқа хоб кардан дуруст аст (шумо ду марҳилаи хоби сустро аз сар мегузаронед ва худро ором ҳис мекунед). Пас аз 30-60 дақиқа хобидан, шумо худро хаста ҳис мекунед. Аммо 90 дақиқа як давраи пурра аст, он ба шумо кӯмак 
                                мекунад, ки ба осонӣ аз хоб бедор шавед ва зиёдшавии энергияро эҳсос кунед.
                            </p>
                        
                            <p>
                                Як хоби кӯтоҳ дар давоми рӯз метавонад хеле фоидаовар бошад, аммо хоби аз ҳад дароз метавонад баръакс бошад.
                            </p>
                        </div>
                        
                        <div class="article_block" id="treatment">
                            <h2>Чӣ тавр сифати хобро беҳтар кардан мумкин аст?</h2>
                            <ul>
                                <li>реҷаи муқаррариро нигоҳ доред;</li>
                                <li>беҳтар аст, ки то 23 соат хоб равед;</li>
                                <li>фазои оромро эҷод кунед;</li>
                                <li>истеъмоли кофеинро дар вақти хоб кам кунед;</li>
                                <li>бо фаъолияти ҷисмонӣ машғул шавед;</li>
                                <li>пеш аз хоб аз истеъмоли хӯрок худдорӣ намоед;</li>
                                <li>пеш аз хоб аз истифодаи техникаи электронӣ худдорӣ намоед;</li>
                                <li>пеш аз хоб сайру гашт дар ҳавои тоза ба шумо кӯмак мекунад, ки зуд хоб равед;</li>
                                <li>пеш аз хоб шамол додани ҷои хоби худро фаромӯш накунед;</li>
                                <li>чароғҳои ҷои хобро хомӯш кунед, вагарна хоби шумо ба эҳтимоли зиёд рӯякӣ хоҳад буд, ки имкон намедиҳад, ки баданатон пурра истироҳат ва барқарор шавад.</li>
                                <li>олимон тавсия медиҳанд, ки сари худро ба шимол ё шарқ рӯ оварда хоб кунед;</li>
                                <li>беҳтар аст, ки бараҳнатар хоб равед ва агар ях кунед, ба ҷои пӯшидани либоси гарм, худро бо кӯрпаи иловагӣ пӯшед;</li>
                                <li>ҷои хоб бояд ҳамвор бошад, на хеле нарм ва на сахт;</li>
                                <li>на хунук, на гарм. Роҳи дигари исботшудаи ба хоб омода кардани бадан душ аст. Душ дар ҳарорати бароҳат пеш аз хоб ба шумо имкон медиҳад, ки системаи мушакҳоро ором кунед;</li>
                                <li>дар ҳолати уфуқӣ хобидан лозим аст, беҳтараш бо навбат - ё дар тарафи рост ё чап. Коршиносон  дар шикам хоб рафтанро тавсия намедиҳанд;</li>
                                <li>агар дар давоми рӯз бошад, пас то се. Ним соати хоби рӯзона воқеан имкон медиҳад, ки пас аз шаби бехобӣ барқарор шавед. Аммо агар зарурати хоби рӯзона дошта бошад, ин бояд ба таври қатъӣ то соати 15.00 анҷом дода шавад. Он гоҳ шумо бояд бо худ мубориза баред, вагарна шумо шабона хоб карда наметавонед.</li>
                            </ul>
                            
                            <p>
                                Барои он ки аз субҳ ба табъи болида оғоз бахшед, муддати дароз дар бистар нахобед, дарҳол пас аз бедор шудан дароз кашед, табассум кунед ва бархезед.
                                Онро оҳиста-оҳиста ва бо хушнудӣ иҷро кунед.
                            </p>
                        </div>
                        
                        
                    </div>
                    <div class="used_sources">
                        <details>
                            <summary>Сарчашмаҳои истифодашуда</summary>
                            <ul>
                                <li>Чем полезен сон. <br> <a href="https://ormatek.com/blog/ zdorovyy-son/chem-polezen-son/">https://ormatek.com/blog/ zdorovyy-son/chem-polezen-son/</a></li>
                                <li>Хороший сон — необходимое условие здорового образа жизни. <br> <a href="https://www.5gkb.by/patsientam/zdorovyj-obraz-zhizni/khoroshij-son-neobkhodimoe-uslovie-zdorovogo-obraza-zhizni/">https://www.5gkb.by/patsientam/zdorovyj-obraz-zhizni/khoroshij-son-neobkhodimoe-uslovie-zdorovogo-obraza-zhizni/</a></li>
                                <li>Что такое правильный сон и как его добиться. <br><a href="https://www.sport-express.ru/zozh/reviews/pravilnyy-son-skolko-chasov-nado-spat-cheloveku-normy-po-vozrastu-kak-luchshee-vremya-dlya-sna-bessonnica-1738590/">https://www.sport-express.ru/zozh/reviews/pravilnyy-son-skolko-chasov-nado-spat-cheloveku-normy-po-vozrastu-kak-luchshee-vremya-dlya-sna-bessonnica-1738590/</a></li>
                                <li>5 шагов на пути к хорошему ночному сну. <br><a href="https://olympics.com/athlete365/ru/благополучие/5-шагов-чтобы-обеспечить-хороший-сон/">https://olympics.com/athlete365/ru/благополучие/5-шагов-чтобы-обеспечить-хороший-сон/</a></li>
                                <li>Всем спать: 15 правил здорового сна. <br><a href="https://www.forbes.ru/forbeslife-photogallery/dosug/265097-vsem-spat-15-pravil-zdorovogo-sna">https://www.forbes.ru/forbeslife-photogallery/dosug/265097-vsem-spat-15-pravil-zdorovogo-sna</a></li>
                            </ul>
                        </details>
                    </div>
                    
                    <div class="share_article">
                        <div class="share_text">
                            <p>Ин мақоларо мубодила кунед</p>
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