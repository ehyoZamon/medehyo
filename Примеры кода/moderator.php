<?php
require_once "../tj/base.php";
session_start();

if(isset($_SESSION["authorized"])){
    if($_SESSION["authorized"]!="ehyozamon@gmail.com"){
        header("Location: moderator_login.php");
        exit();
    }
}else{
    header("Location: moderator_login.php");
    exit();
}

if(isset($_REQUEST["moderator_login"])){
    if($_REQUEST["moderator_login"]=="ehyozamon@gmail.com"){
        if($_REQUEST["moderator_password"]=="4919"){
            $_SESSION["authorized"]="ehyozamon@gmail.com";
            header("Location: moderator.php");
        }else{
            $message="Парол ё логин хато ворид карда шуд!";
        }
    }else{
        $message="Парол ё логин хато ворид карда шуд!";
    }
}
?>
<!DOCTYPE html>
<html lang="tg">
<head>
<title>Moderator</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,7,9,10,chrome=1"> 
	<meta name="keywords" content="moderator, add disease, add symptoms, change symptoms, change disease"/>
    <meta name="description" content="Moderator page">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="robots" content="index, follow">
    
    <meta name="copyright" content="© 2024 Ehyo">
    <meta name="og:title" content="Moderator">
    <meta property="og:description" content="Moderator page"/>
    <meta name="og:image" content="https://www.ehyozamon.com/images/m-logo-400.png"/>
	<meta property="og:image:alt" content="" />
	<meta property="og:site_name" content="Ehyo" /> 
	<meta property="og:type" content="page" />
	<meta property="og:locale" content="tg_TG" />
	<meta property="article:author" content="Mirzobakhtiyor Rahmatov" /> 
	<meta property="article:publisher" content="Ehyo" />
    
    <meta http-equiv="cache-control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <link rel="shortcut icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/apple-touch-icon.png">
    <link rel="stylesheet" media="all" href="/css/index.css?v=<?= time(); ?>"/>
    <link rel="stylesheet" href="/css/moderator.css?v<?= time(); ?>"/>
</head>

<script>
    function publicate_disease(elem){
        if(($("#disease-photo-input").val()).length>0){
            var formData=new FormData(elem);
            formData.append("type","add_images");
            $.ajax({
               url: "moderator_logic.php",
               type: "POST",
               data: formData,
               dataType: "json",
               cache: false,
               processData: false,
               contentType: false,
               beforeSend: function(){
                   $(".photo-loader").css("display","block");
               },
               success: function(data){
                    $(".photo-loader").css("display","none");
                    console.log(data);
                    if(data["message"]=="success"){
                        var photo_container=$("<div class='photo_loaded'></div>").attr("condition_src",data["condition_photo"]);
                        $("<img class='uploaded_disease_photo'>").attr("src","/images/disease_photos/"+data["condition_photo"]).appendTo(photo_container);
                        $("<img src='/images/icons/remove.svg' class='remove_photo_icon'>").on("click",function(){
                            $(this).parent().remove();
                        }).appendTo(photo_container);
                        $(photo_container).appendTo(".condition_photos_loaded");
                        $("#disease-photo-input").val("");
                        $("#disease-photo-input").html("");
                    }
               }
            });
            return 0;        
        }
        
        var formData=new FormData(elem);
        var body_parts=[];
        var symptoms=[];
        var age_affects=[];
        var habit_affects=[];
        var risk_group_affects=[];
        
        $(".human_body_parts_to_publicate").find(".human_body_part").each(function(){
            body_parts.push($(this).html().replaceAll(",","&"));
        });
        
        $(".disease_symptoms_to_publicate").find(".symptom_value").each(function(){
            symptoms.push($(this).html().replaceAll(",","&")); 
        }); 
        
        $(".age_affect_table").find(".probability_value").each(function(){
            var age_from=$(this).find(".age_from").html();
            var age_to=$(this).find(".age_to").html();
            var probability_percentage=$(this).find(".probability_percentage").html();
            age_affects.push(age_from+"&"+age_to+"&"+probability_percentage);
        });
        
        $(".habit_affect_table").find(".bad_habit_value").each(function(){
            var bad_habit=$(this).find(".bad_habit").html().replaceAll("&","");
            var habit_affect=$(this).find(".habit_affect").html().replaceAll("&","");
            habit_affects.push(bad_habit.replaceAll(",","$")+"&"+habit_affect);
        });
        
        $(".risk_affect_table").find(".risk_group_affect_value").each(function(){
            var risk_question=$(this).find(".risk_affect_question").html().replaceAll("&","");
            var risk_data=$(this).find(".risk_affect_data").html().replaceAll("&","");
            
            risk_group_affects.push(risk_question.replaceAll(",","$")+"&"+risk_data);
        });
        
        
        var weight_affect=0;
        var weight_min_affect=$("#weight_min_affect").prop("checked");
        var weight_max_affect=$("#weight_max_affect").prop("checked");
        
        if(weight_min_affect && weight_max_affect){
            weight_affect=2;
        }else if(weight_min_affect){
            weight_affect=1;
        }else if(weight_max_affect){
            weight_affect=2;
        }
        
        var condition_photos=[];
        $(".photo_loaded").each(function(){
            condition_photos.push($(this).attr("condition_src")); 
        });
        
        formData.append("type","publicate_disease");
        formData.append("symptoms",symptoms);
        formData.append("body_parts",body_parts);
        formData.append("age_affects",age_affects.join(","));
        formData.append("habit_affects",habit_affects);
        formData.append("risk_group_affects",risk_group_affects);
        formData.append("weight_affect",weight_affect);
        formData.append("condition_photos",condition_photos);
        
        console.log(age_affects.join(","));
        console.log(habit_affects);
        console.log(risk_group_affects);
        console.log(condition_photos);
        
        if(symptoms.length>0 && body_parts.length>0){
            $.ajax({
                url: "../pages/moderator_logic.php",
                "type": "POST",
                data: formData,
                dataType: "json",
                cache : false,
                processData: false,
                contentType: false,
                beforeSend: function(){
                    $(".loaderContainer").css("display","flex");
                },
                success: function(data){
                    console.log(data);
                    $(".loaderContainer").css("display","none");
                    if(data["message"]=="success"){
                        $(".disease_symptoms_list").find(".disease_symptom").remove();
                        $(".human_body_parts_to_publicate").find(".human_body_part").remove();
                        elem.reset();
                        $(".probability_value").remove();
                        $(".bad_habit_value").remove();
                        $(".risk_group_affect_value").remove();
                        $(".photo_loaded").remove();
                        $(".condition_photos_loaded").html("");
                        $(".body_structure").find(".selected_body_part").removeClass("selected_body_part");
                        $("body").scrollTo(".disease_name",{duration: 1000});
                        alert("Маълумоти нав бомуваффақият нашр карда шуд.")
                    }
                }
            });
        }else{ 
            console.log(symptoms);
            console.log(body_parts);
            alert("Лутфан тамоми формаро пур кунед.")
        }
    }
</script>
<body>

    <?=$header;?>
    
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href="/">Ehyo</a></li>
                    <li>Модератор</li>
                </ul>
            </nav>
            
            <div class="moderator_container">
                
                <div class="moderator_info">
                    
                    <div class="moderator_text">
                        <div class="moderator_text_wrap">
                            <div class="moderator_text_content">
                                <h1>Иловакунии беморӣ</h1> 
                                <form method="POST" class="fill_disease_data_form" enctype="multipart/form-data" onsubmit="publicate_disease(this);">
                                <div class="disease_name disease_block">
                                    <h3>Номи беморӣ:</h3>
                                    <input type="text" class="disease_info_name" placeholder="Мисол сактаи дил" name="disease_info_name" minlength="2" maxlength="255" required>
                                    <div class="disease_name_autofillment_list">
                                        <ul class="disease_name_autofillment">
                                        </ul>
                                    </div>
                                </div>    
                                
                                <div class="human_body_parts disease_block">
                                    <h3>
                                        Узвҳо (аз расм интихоб намоед): 
                                    </h3>
                                    <ul class="human_body_parts_to_publicate" name="disease_info_body_parts">
                                      
                                            
                                    </ul>
                                </div>
                                
                                <div class="disease_symptoms disease_block">
                                    <h3>
                                        Аломатҳо: 
                                    </h3>
                                    <div class="disease_symptoms_to_publicate" name="disease_info_symptoms">
                                        <div class="disease_symptoms_input">
                                            <input type="text" class="symptom_input" placeholder="аломати беморӣ"><input class="add_symptom" type="button" value="+">
                                        </div>
                                        <div class="symptom_autofillment">
                                        </div>
                                        <ul class="disease_symptoms_list">
                                        </ul>
                                    </div>
                                </div>
                                
                                <div class="gender_associavity disease_block">
                                    <h3>
                                        Вобастагӣ аз ҷинс
                                    </h3>
                                    <div class="gender_associavity_container">
                                        <p>Зан: <input type="number" class="inf_to_female" name="inf_to_female" placeholder="50" value="50" min="0" max="100" required></p>
                                        <p>Мард: <input type="number" class="inf_to_male" name="inf_to_male" placeholder="50" value="50" min="0" max="100" required></p>
                                    </div>
                                </div>
                                
                                <div class="age_affect disease_block"> 
                                    <h3>Вобастагӣ аз сол</h3>
                                    <div class="age_affect_container">
                                        <section>Аз(cол) <input type="number" id="age_from" min="1" max="99" placeholder="1"></section>
                                        <section>То(сол) <input type="number" min="2" max="100" id="age_to" placeholder="100"></section>
                                        <section>Эҳтимолият <p class="probability_container"><input type="number" id="age_probability" placeholder="%"><input class="add_probability" type="button" value="+"></p></section>
                                    </div>
                                    <table class="age_affect_table">
                                        <thead>
                                            <tr>
                                                <td>
                                                    Аз
                                                </td>
                                                <td>
                                                    &#8212;
                                                </td>
                                                <td>
                                                    То
                                                </td>
                                                <td>
                                                    Фоиз
                                                </td>
                                                <td>
                                                </td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="habits_affect disease_block">
                                    <h3>Вобастагӣ аз одатҳои бад</h3>
                                    <div class="habit_affect_container">
                                        <section><input type="text" placeholder="Одати бад" maxlength="255" minlength="3" id="bad_habit"></section>
                                        <section><input type="number" id="habit_affect" min="1" max="10" placeholder="%"></section>
                                        <section><input class="add_habit_affect" type="button" value="+"></section>
                                    </div>
                                    
                                    <div class="habit_autofillment">
                                        
                                    </div>
                                    
                                    <table class="habit_affect_table">
                                        <thead>
                                            <tr>
                                                <td>
                                                    Одат
                                                </td>
                                                <td>
                                                    Фоиз
                                                </td>
                                                <td>
                                                </td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                
                                
                                <div class="risk_group_affect disease_block">
                                    <h3>Вобастагӣ аз гурӯҳи хафви беморӣ (группа риска)</h3>
                                    <div class="risk_group_affect_container">
                                        <input type="text" placeholder="Савол м: Шумо диабети қанд доред?" maxlength="255" minlength="3" id="risk_group_question">
                                        <div class="risk_affect_input">
                                            <input type="text" class="risk_input" id="risk_input" placeholder="м: Ҳа-3;Не-0"><input class="add_risk_data" type="button" value="+">
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="risk_group_autofillment">
                                        
                                    </div>
                                    
                                    <table class="risk_affect_table">
                                        <thead>
                                            <tr>
                                                <td>
                                                    Савол
                                                </td>
                                                <td>
                                                    Ҷавоб
                                                </td>
                                                <td>
                                                </td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="weight_affect disease_block">
                                    <h3>Вобастагӣ вазн</h3>
                                    <div class="weight_affect_container">
                                        <section><input type="checkbox" name="weight_min_affect" id="weight_min_affect"><span>Таъсири камии вазн</span></section>
                                        <section><input type="checkbox" name="weight_max_affect" id="weight_max_affect"><span>Таъсири зиёдатии вазн</span></section>
                                    </div>
                                </div>
                                
                                <div class="photo_affect disease_block">
                                    <h3>Муайянкунӣ аз рӯи сурат</h3>
                                    <div class="disease-photo-upload">
                                        <label for="disease-photo-input">Интихоби сурат</label>
                                        <input type="file" accept=".jpg,.JPG,.jpeg,.JPEG,.png,.gif,.PNG,.GIF,.WEBP,.webp,image/*" class="siteInput"  multiple max="1"  id="disease-photo-input" name="condition_photos">
                                        <img src="/images/photo-loader.gif" class="photo-loader" style="display: none; width: 30px;">
                                    </div>
                                    <div class="condition_photos_loaded">
                                        
                                    </div>
                                </div>
                                
                                <input type="submit" value="Сабт">
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="moderator_image">
                        <div class="human_body">
                            <div class="body_structure">
                                <svg class="man_body_structure human_parts"  xmlns="http://www.w3.org/2000/svg" xml:space="preserve"  version="1.1" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd"
                                            viewBox="0 0 21000 29700" xmlns:xlink="http://www.w3.org/1999/xlink">
                                            <defs>
                                            <style type="text/css">
                                            <![CDATA[
                                            .body_part {fill-opacity:0.0000;}
                                            ]]>
                                            </style>
                                            <clipPath id="id0">
                                            <rect x="1620.41" y="1571.23" width="17577.7" height="27170.1"/>
                                            </clipPath>
                                            </defs>
                                            <g id="Слой_x0020_1">
                                            <metadata id="CorelCorpID_0Corel-Layer"/>
                                            <g style="clip-path:url(#id0)">
                                            <image id="human_body_min_x0020__x0028_1_x0029_.png" x="1620.41" y="1571.24" width="17577.69" height="27170.09" xlink:href="/images/body_structure/human_body.png"/>
                                            </g>
                                            <path id="output-onlinepngtools_x0020_-_x0020_2023-07-21T055343.061.svg" class="body_part" d="M9929.28 3037.68c1.14,26.83 2.02,53.55 2.04,79.56 3.84,-10.92 7.46,-22.08 10.85,-33.48l0 -6.95c-3.95,-13.27 -8.25,-26.33 -12.89,-39.13z"/>
                                            <path id="Orbicularis oculi right" class="body_part" d="M9929.28 3037.68c1.14,26.83 62.6,16.01 62.62,42.02 -66.79,192.8 -62.25,175.95 -172.99,230.73 -115.93,126.95 -278.03,152.71 -411.06,67.93 -589.13,-375.55 82.68,-825.72 383.91,-555.54 59.09,52.98 106.1,128.18 137.52,214.86z"><title>Чашми рост</title></path>
                                            <path id="Orbicularis oculi left" class="body_part" d="M10730.39 3409.27c-125.63,84.9 -345.36,-59.14 -478.39,-143.92 -54.8,-178.49 -88.84,-237.04 -18.44,-214.77l88.44 -136.02c-3.78,-75.33 325.72,-281.17 559.55,-65.87 217.49,179.97 77.99,369.45 -151.16,560.58z"><title>Чашми чап</title></path>
                                            <path id="Auris right" class="body_part" d="M8700.68 3617.19c2.06,-37.07 2.69,-113.12 1.88,-228.15 0,-1.22 0.36,-2.32 1.09,-3.32 6.86,-9.49 14.33,-16.85 19.77,-27.47 10.22,-20.06 34.85,-51.68 60.57,-55.21 22.76,-3.11 40.99,-3.79 54.69,-2.04 39.98,5.06 65.58,43.6 73.1,79.77 44.12,212.04 90.24,423.45 134.91,635.63 5.25,24.93 4.15,37.12 -15.74,53.35 -14.14,11.57 -23.6,18.85 -28.38,21.84 -25.29,15.76 -68.59,23.36 -93.18,1.64 -18.52,-16.35 -39.35,-31.27 -42.24,-47.9 -0.21,-1.26 -0.81,-2.33 -1.8,-3.2l-8.46 -7.72c-0.89,-0.8 -1.33,-1.77 -1.33,-2.91l0 -3.16c0,-1.39 -0.41,-2.66 -1.22,-3.83 -15.11,-22.23 -86.87,-125.7 -85.85,-130.61 0.23,-1.17 0.08,-2.29 -0.47,-3.35 -8.54,-17.18 -16.71,-34.49 -24.51,-51.94 -5.93,-13.24 -10.56,-27.14 -13.9,-41.67 -4.42,-19.18 -7.79,-36.39 -14.45,-56.66 -12.18,-37.22 -17.01,-78.25 -14.48,-123.09z"><title>Гӯши рост</title></path>
                                            <path id="Auris left" class="body_part" d="M11435.87 3311.39c22.91,20.87 52.14,52.65 60.83,82.96 6.96,24.2 19.8,44.74 21.84,70.27 4.99,62.42 -4.41,127.14 -15.92,188.16 -17.39,91.95 -37.52,182.02 -81.66,263.28 -21.09,38.85 -48.62,73.64 -69.75,112.53 -24.79,45.62 -43.33,84.73 -104.02,74.96 -10.95,-1.77 -35.04,-10.69 -43.88,-18.61 -6.96,-6.21 -42,-43.62 -46.89,-43.99 -3.34,-0.28 -5.91,-3.07 -5.91,-6.42 0,-0.51 0.06,-1.01 0.18,-1.5 49.24,-203.6 97.82,-406.69 145.75,-609.3 7.03,-29.65 14.5,-59.19 22.39,-88.62 12.51,-46.55 53.84,-56.21 95.58,-41.85 5.77,1.99 16.91,13.98 21.46,18.13z"><title>Гӯши чап</title></path>
                                            <path id="Nasus" class="body_part" d="M10190.28 3078.74c1.5,6.42 21.68,67.1 23.09,73.53 13.07,59.8 24.21,53.57 38.63,113.08 10.51,43.35 25.89,83.16 38.17,126.1 4.6,16.04 15.5,52.77 20.99,68.56 3.04,8.75 10.56,24.65 13.76,31.14 1.04,2.12 16.59,38.85 18.53,41.01 14.14,22.52 -3.73,10.83 22.34,46.25 3.43,5.97 6.58,19.37 8.76,25.37 2.68,7.36 -4.56,1.41 -4.84,9.38 -1.69,47.45 -49,87.11 -100.88,89.44 -7.17,0.32 -14.37,-0.47 -21.62,-2.36 -13.85,-3.63 -27.27,-8.4 -40.81,-12.92 -2.94,-0.98 -6.89,-2.08 -11.85,-3.29 -9.03,-2.2 -17.74,-1.1 -26.68,0.76 -15.88,3.31 -31.43,7.17 -47.55,9.38 -25.74,3.53 -50.95,1.85 -76.24,-3.57 -8.04,-1.72 -16.07,-3.46 -24.09,-5.24 -6.53,-1.44 -11.45,-2.26 -14.76,-2.47 -4.27,-0.25 -6.99,-0.26 -8.16,-0.02 -3.45,0.73 -7.1,1.19 -10.34,2.06 -18.46,5 -36.01,12.81 -54.81,16.55 -15.03,1.09 -9.84,1.3 -15.03,1.09 -52.01,-15.9 -88.79,-2.65 -90.76,-50.3 -0.43,-10.32 -1.49,-28.87 2.96,-38.25 5.48,-11.52 -3.54,-29.68 3.96,-40.14 12.12,-22.91 12.08,-32.86 26.16,-64.68 1.73,-1.9 12.62,-52.8 13.63,-54.47 5.48,-9.09 3.92,-33.39 6.86,-42.03 4.54,-13.34 13.17,-43.83 17.07,-57.35 9.04,-31.34 20.44,-51.22 28.34,-82.85 19.67,-78.79 49.59,-113.53 66.79,-192.8 0.06,-0.25 -238.8,-286.15 -238.59,-286.3 -30.18,-33.61 175.81,-58.1 191.03,-63.83 7.5,-2.83 159.86,-15.41 168.6,-15.97 12.9,-0.84 161.54,9.41 173.28,14.25 13.3,5.48 149.63,54.71 161.35,62.87 0.14,0.09 -257.33,287.86 -257.29,288.02z"><title>Бинӣ</title></path>
                                            <path id="Frontalis" class="body_part" d="M9221.8 2597.25c-28.16,-131.25 -45.16,-193.69 -47.71,-215.04 -35.14,-295.72 229.29,-513.38 429.73,-582.28 474.37,-142.34 486.39,424.11 487.68,477.18 -11.31,-217.28 33.45,-316.26 139.34,-439.72 127.23,-192.63 1011.27,152.01 740.54,560.14 -0.6,18.62 -29.85,60.61 -19.48,202.98 -2.82,21.48 34.95,393.95 15.36,349.81 -97.34,-158.67 -213.42,-188.88 -320.68,-192.38 -42.9,-1.41 -85.52,-0.82 -128.15,4.71 -24.73,3.21 -49.26,20.33 -70.86,28.07 -151.55,-93.04 -287.11,-66.92 -334.63,-77.12 -101.6,-0.5 -238.4,21.55 -330.51,64.95 -4.8,2.26 -34.79,18.18 -41.93,20.83 -0.36,0.13 -89.03,-49.25 -93.05,-49.97 -57.01,-10.13 -130.94,-5.99 -200.89,8.02 -38.43,1.51 -206.49,105.48 -219.62,144.95 -32.03,24.1 -6.45,-113.96 -5.14,-305.13z"><title>Пешонӣ</title></path>
                                            <path id="Ora" class="body_part" d="M10603.2 4065.01c17.75,65.27 59.99,112.31 90.47,255 5.08,313.79 -246.2,571.76 -546.61,604.56 -275.38,-26.42 -542.73,-141.64 -672.74,-581.95 61.13,-147.53 105.58,-353.55 317.46,-578.99 32.75,-9.45 129.39,-86.05 161.4,-80.6 69.62,11.84 108.57,14.88 128.87,13.71 0,0 8.79,-1.68 81.59,-13.72 68.05,-11.25 148.98,25.99 156.25,28.66 13.22,4.86 121.48,24.02 283.31,353.33z"><title>Даҳон</title></path>
                                            <path id="Tempolaris right" class="body_part" d="M9205.79 2490.19c-359.68,-731.99 -291.75,805.76 -279.38,960.53 219.48,115.2 348.09,-707.71 279.38,-960.53z"><title>Мушаки темпоралии рост</title></path>
                                            <path id="Tempolaris left" class="body_part" d="M10960.97 2519.77c307.9,-771.37 394,745.46 315.5,967.97 -204.44,130.99 -368.69,-704.81 -315.5,-967.97z"><title>Мушаки темпоралии чап</title></path>
                                            <path id="Head Up" class="body_part" d="M10950.58 2578.69c-11.15,-22.72 -12.6,-51.94 10.63,-142.38 15.78,-61.45 75.97,-205.62 48.36,-275.26 -27.43,-69.18 -57.21,-107.35 -108.82,-160.6 -99.75,-102.92 -286.75,-190.38 -622.39,-200.76 -168.61,131.31 -176.22,295.73 -188.56,419.02 -23.22,-134.68 -53.04,-310.46 -185.75,-398.1 -109.18,-48.8 -214.92,-46.1 -300.22,-20.68 -19.48,5.8 -32.11,6.68 -50.04,15.33 -64.76,31.28 -84.46,44.95 -122.84,74.18 -193.47,147.3 -304.79,407.98 -239.55,572.24 -92.97,-116.35 -77.34,-178.36 -181.15,-153.51 76.08,-162.79 495.28,-699.3 1081.5,-710.18 615.71,59.58 819.85,276.19 1078.29,735.04 -125.51,-101.38 -219.46,245.66 -219.46,245.66z"><title>Болои сар</title></path>
                                            <path id="Faciem right" class="body_part" d="M9860.43 3691.2c17.74,65.28 -286.8,248.1 -353.33,565.42 -136.28,325.34 404.86,554.09 255.61,560.07 -141.41,5.61 -689.1,-187.39 -728.02,-857.12 -29.43,-138.3 -55.64,-260.95 -108.28,-508.85 103.89,48.77 239.53,-255.59 242.56,-320.21 69.62,11.84 185.96,227.26 206.26,226.09 0,0 84.37,80.37 157.17,68.33 132.72,53.43 352.5,-205.36 392.71,-152.43 9.2,3.39 -16.13,80.47 -58.85,209.54 -19.76,59.67 -77.19,127.6 -5.83,209.16z"><title>Рӯйи рост</title></path>
                                            <path id="Faciem left" class="body_part" d="M10336.28 3676.35c-17.89,64.45 267.04,258.46 334.13,571.8 137.42,321.26 -272.67,533.9 -122.18,539.81 142.6,5.54 604.43,-150.66 617.8,-818.45 58.18,-147.06 57.36,-236.98 110.44,-481.77 -104.76,48.15 -262.05,-287.78 -265.11,-351.59 -70.2,11.69 -187.51,224.42 -207.98,223.26 0,0 -85.07,79.36 -158.48,67.47 -133.83,52.76 -355.45,-202.78 -395.99,-150.51 -9.28,3.34 16.26,79.46 59.34,206.9 19.92,58.93 99.99,112.54 28.03,193.08z"><title>Рӯйи чап</title></path>
                                            <path id="Neck" class="body_part" d="M7461.9 6073.84c2652.28,252.43 2769.71,381.91 5300.12,-7.02 -1012.02,-191.82 -1510.78,-219.56 -1662.02,-516.82 -182.87,-359.4 30,-895.59 -24.41,-1192.53 -76.3,647.13 -1500.59,842.53 -1919.61,39.61 -30.98,577.92 62.5,839.28 19.02,1077.92 -12.86,70.58 -163.88,126.73 -217.5,174.76 -290.83,260.46 -782.5,400.24 -1495.6,424.08z"><title>Гардан</title></path>
                                            <path id="Deltoid right" class="body_part" d="M9714.83 6288.88c-1871.89,55.37 -2715.26,912.84 -3596.66,2081.83 -53.73,-660.56 20.43,-2073.32 1343.73,-2296.87 226.18,20.93 1309.26,144.11 2252.93,215.04z"><title>Китфи рост</title></path>
                                            <path id="Biceps right" class="body_part" d="M7117.56 9847.9c-439.37,615.74 -443.02,1167.29 -1098.71,1029.62 -284.39,11.28 -692.9,-301.21 -811.29,-472.12 101.17,-364.08 385.34,-656.9 910.61,-2034.69 268.2,-453.42 1196.09,-1400.81 1345.01,-1350.84 274.4,2405.45 -487.07,2849.79 -345.62,2828.03z"><title>Битсепси рост</title></path>
                                            <path id="Arm right" class="body_part" d="M3842.99 13616.02c-150.21,-72.05 -675.16,-427.56 -736.4,-486.17 682.52,-698.99 1544.74,-2396.52 2176.69,-2927.42 -204.83,530.91 1072.17,911.37 1237.13,495.89 146.39,307.26 -1300.13,1616.92 -1452.88,1820.34 -571.25,529.47 -409.58,403.91 -1224.54,1097.36z"><title>Бозуи рост</title></path>
                                            <path id="Hand right" class="body_part" d="M3842.99 13616.02c-37.36,63.36 -125.1,253.21 -126.41,328.81 -5.18,261.92 -124.08,348.95 -247.46,565.65 -32.49,57.31 -180.4,384.25 -265.75,313.98 -27.58,81.06 -30.12,106.19 -44.4,190.59 -5.84,35.22 -6.1,76.68 -0.78,124.44 9.53,86.45 5.78,363.53 -138.2,377.09 -126.97,11.72 -163.55,-269.46 -137.45,-453.31 -4.02,-50.99 23.22,-282.58 11.97,-293.97 -28.95,-29.71 -56.56,-18.9 -77.25,12.85 -35.95,55.43 -76.04,107.84 -120.23,157.24 -6.76,7.58 -93.23,317.11 -92.27,355.03 2.23,86.89 18.29,326.2 -137.8,316.89 -232.71,-6.67 -74.19,-602.56 -54.61,-734.62 5.68,-37.98 131.77,-119.94 64.59,-187.63 -35.05,-35.37 -61.22,-4.45 -82.49,23.23 -47.2,61.53 -173.36,399.52 -172.2,462.14 0.93,51.05 50.61,270.28 -64.17,276.89 -150.33,84.73 -192.51,-123.06 -206.11,-226.96 -7.87,-59.45 44.52,-399.44 60.9,-457.61 20.75,-73.33 127.72,-230.01 122.39,-230.89 -286.05,-1.05 -84.31,341.05 -337.21,577.01 -268.49,-75.94 -134.65,-826.11 76.35,-926.44 33.26,-229.57 126.17,-230.72 221.94,-393.71 44.31,-75.5 95.36,-146.85 153.17,-214.02 116.81,-135.83 497.77,-479.12 781.54,-362.96 146.3,-188.1 29.54,-102.2 811.94,400.28z"><title>Дасти рост</title></path>
                                            <path id="Deltoid left" class="body_part" d="M10402.83 6312.8c1872.17,-62.8 2097.53,455.77 3774.73,1852.06 44.76,-626.76 -92.13,-1820.92 -1415.54,-2098.04 -484.3,83.55 -1624.35,207.38 -2359.19,245.98z"><title>Китфи чап</title></path>
                                            <path id="Biceps left" class="body_part" d="M13378.39 9804.64c611.33,971.92 552.01,811.18 548.14,867.74 317.87,26.18 1187.7,-135.24 1224.18,-673.83 -291.31,-281.55 -263.56,-525.72 -915.9,-1744.49 -263.97,-332.03 -1268.05,-1077.5 -1510.11,-1256.52 -288.47,2204.47 778.7,2890.9 653.69,2807.1z"><title>Битсепси чап</title></path>
                                            <path id="Arm left" class="body_part" d="M16845.19 13321.02c99.65,-91.25 677.23,-552.41 744.51,-604.94 -924.48,-537.92 -1673.68,-2262.32 -2438.99,-2717.53 31.76,217.25 -684.01,808.79 -1220.31,617.27 -73.32,324.62 1167.36,1427.74 1398,1480.2 573.34,629.15 1018.63,799.01 1516.79,1225z"><title>Бозуи чап</title></path>
                                            <path id="Hand left" class="body_part" d="M16845.19 13321.02c43.71,63.52 183.02,126.95 185.98,200.35 10.99,254.35 42.01,362.97 186.49,579.97 38.05,57.38 212.57,382.68 308.23,319.23 248.29,223.35 62.07,848.53 292.67,772.7 144.58,18.38 180.51,-343.57 76.7,-523.34 3.58,-49.24 -32.44,-216.69 -19.88,-227.12 32.33,-27.22 89.95,-41.1 114.09,-9.17 41.96,55.75 63.08,76.01 114.29,126.37 7.83,7.73 112.14,312.73 111.79,349.46 -0.84,84.17 -46.61,374.04 130.67,373.64 264.43,6.37 104.78,-639.02 79.95,-768.2 -7.2,-37.16 -152.13,-123.62 -77.08,-185.56 39.16,-32.38 69.52,-0.94 94.23,27.08 54.86,62.29 127.69,397.1 127.58,457.78 -0.06,49.47 -10,250.51 120.62,263.26 172.55,90.48 161.32,-99.88 174.76,-199.9 7.79,-57.24 -39.08,-376.88 -58.84,-434.22 -25.02,-72.27 -207.55,-314.86 -201.51,-315.41 280.17,66.9 150.26,603.73 432.99,556.56 316.61,-365.09 6.13,-847.73 -283.2,-842.15 283.69,-2.89 -546.53,-1179.31 -1071.72,-971.01 -80.11,-332.6 -124.28,-108.41 -838.81,449.68z"><title>Дасти чап</title></path>
                                            <path id="Pectoralis major right" class="body_part" d="M7439.37 6952.6c0,0 611.2,-640.54 2319.59,-663.72 -257.91,505.89 641.69,1041.89 79.1,2155.87 -728.96,546.83 -1317.15,539.34 -1766.86,277.33 -382.61,-242.06 -873.68,-1678.41 -631.83,-1769.48z"><title>Мушаки калони рости сина</title></path>
                                            <path id="Pectoralis major left" class="body_part" d="M12754.63 6923.42c0,0 -625.62,-637.91 -2374.3,-660.99 264,503.81 -656.82,1037.6 -80.97,2146.99 746.16,544.58 1348.22,537.12 1808.53,276.19 391.64,-241.06 894.3,-1671.5 646.74,-1762.19z"><title>Мушаки калони чапи сина</title></path>
                                            <path id="Stomach left" class="body_part" d="M12675.02 7736.79c-413.37,1491.95 -1506.19,1089.92 -2116.9,843.21 -208.53,-84.24 -349.31,42.32 -382.1,119.43 -2.2,-2.3 -212.66,6849.05 29.91,6848.08 -87.02,89.33 1932.48,-2820.14 2067.07,-2820.14 128.28,-121.33 -39.18,-604.54 -63.93,-1854.78 71.29,-735.51 804.29,-1567.7 465.95,-3135.8z"><title>Шиками чап</title></path>
                                            <path id="Stomach right" class="body_part" d="M7383.51 9203.1c140.9,24.53 -25.6,-1514.4 130.88,-1562.4 102.94,1335.75 1409.87,1472.79 2090.18,963.58 175.29,-131.21 346.18,142.86 346.18,142.86 290.58,-130.04 157.52,6057.81 80.41,6579 -256.2,308.2 -1138.51,-1854.64 -2120.87,-2584.73 -170.8,-959.1 271.66,-1092.09 30.63,-1994.14 40.85,-268.94 -47.16,-346.24 -557.41,-1544.17z"><title>Шиками рост</title></path>
                                            <path id="Thigh right" class="body_part" d="M9993.85 15541.69c-64.94,146.32 -1826.15,-3055.53 -2083.56,-2800.28 -76.96,591.68 -1315.97,3835.35 82.36,6893.52 22.65,-227.29 1314.8,1769.51 1852.48,-90.81 29.44,-792.64 180.94,-2886.21 148.72,-4002.43z"><title>Рони рост</title></path>
                                            <path id="Thigh left" class="body_part" d="M10158.6 15437.25c61.56,146.32 2047.77,-2796.72 2114.4,-2709.88 68.09,585.75 1296.47,3924.74 -82.3,6964.2 -21.47,-227.29 -1568.99,1635.67 -1857.77,-259.22 65.67,-830.07 -351.16,-2691.65 -174.33,-3995.1z"><title>Рони чап</title></path>
                                            <path id="Knee right" class="body_part" d="M9016.7 20327.74c-338.34,-21.25 -1059.59,-867.85 -1024.05,-692.81 160.71,353.93 15.7,2180.77 818.75,2045.98 1158.73,37.83 1080.95,-1711.36 1035.36,-2178.85 -150.36,816.53 -688.51,845.65 -830.06,825.68z"><title>Зонуи рост</title></path>
                                            <path id="Knee left" class="body_part" d="M10332.93 19432.35c82.69,1026.63 95.21,1419.19 130.75,1594.23 946.63,1195.98 1417.56,479.98 1518.69,126.6 -28.83,47.57 149.3,-1111.03 208.33,-1461.61 -103.59,-287.49 -1510.38,1660.04 -1857.77,-259.22z"><title>Зонуи чап</title></path>
                                            <path id="Shin right" class="body_part" d="M9685.6 21074.4c-622.15,1058.71 -1473.44,569.18 -1495.64,-85.77 -13.4,469.75 -155.16,1140.8 -31.31,2202.22 177.18,1518.56 556.43,1732.13 589.26,3352.87 66.75,-6.8 959.21,-38.49 987.93,-89.55 -86.63,-2367.7 57.71,-2348.42 186.87,-3209.93 149.48,-997.01 -269.9,-1653.81 -237.11,-2169.84z"><title>Соқи пои рост</title></path>
                                            <path id="Shin left" class="body_part" d="M10499.61 21071.34c66.97,146.32 1037.8,1229.9 1482.76,81.84 119.65,168 176.81,1061.2 44.81,2036.02 -97.37,719.06 -275.92,1229.61 -377.18,1760.8 -162.58,852.93 -191.3,1544.95 -194.33,1598.13 -68.83,-6.8 -1052.7,-38.45 -1082.31,-89.51 310.63,-352.85 5.34,-2034.64 -116.31,-3447.8 -67.93,-789.12 234.26,-1192.14 242.56,-1939.48z"><title>Соқи пои чап</title></path>
                                            <path id="Foot right" class="body_part" d="M9829.87 26810.33c17.75,65.27 241.66,292.27 192.76,487.88 -47.63,701.79 -744.76,508.36 -812.19,573.05 -141.42,5.61 -93.06,380.28 -209.59,486.67 -439.06,285.72 -573.52,476.55 -979,277.57 -339.44,-23.35 -514.43,-166.48 -482.42,-161.03 -124.41,-208.65 677.97,-789.16 821.74,-1001.99 0,0 490.33,-696.23 386.74,-928.76 68.05,-11.25 1045.3,-96.59 1052.57,-93.92 13.22,4.86 -132.44,31.22 29.39,360.53z"><title>Кафи пои рост</title></path>
                                            <path id="Foot left" class="body_part" d="M10343.95 26819.15c-17.76,65.27 -241.81,292.27 -192.88,487.88 98.93,667.97 745.21,508.36 812.68,573.05 96.79,127.17 93.12,389.1 209.72,495.49 439.32,285.72 573.86,467.73 979.58,268.75 339.65,-23.35 514.74,-166.48 482.71,-161.03 62.76,-508.51 -748.93,-648.04 -822.23,-1001.99 0,0 -461.51,-700.64 -357.86,-933.17 -68.09,-11.25 -1075.04,-92.18 -1082.31,-89.51 -13.23,4.86 132.52,31.22 -29.41,360.53z"><title>Кафи пои чап</title></path>
                                            <image xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" width="2000"  xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="/images/icons/rotate.svg" class="rotate_body" onclick="$('.man_back_body_structure').show();$(this).parent().parent().hide();" x="15126.415" y="25255.762"/>
                                            </g>                                        
                                            </svg>
                                        
                                        <svg style="display: none;" class="man_back_body_structure human_parts"  xml:space="preserve" version="1.1" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd" viewBox="0 0 21000 29700"
                                           id="svg32"
                                           xmlns:xlink="http://www.w3.org/1999/xlink"
                                           xmlns="http://www.w3.org/2000/svg"
                                           xmlns:svg="http://www.w3.org/2000/svg"> 
                                           <defs id="defs1">     
                                            <clipPath id="id0"><rect x="1288.26" y="818.19" width="18087.79" height="28382.35" id="rect1" /></clipPath> </defs> 
                                            <g id="Слой_x0020_1">  
                                                <metadata id="CorelCorpID_0Corel-Layer"/>  
                                                <g
                                                   style="clip-path:url(#id0)"
                                                   clip-path="url(#id0)"
                                                   id="g1">   <image
                                                   x="1288.26"
                                                   y="818.20001"
                                                   width="18087.789"
                                                   height="28355.269"
                                                   xlink:href="/images/body_structure/human_body_back_ImgID1.png"
                                                   id="image1" />
                                                </g>
                                           <path class="body_part" d="M12063.27 8652.02c31,-150.97 62,-271.74 62,-452.9 0,-301.91 124.01,-603.85 155.01,-875.57 31,-301.93 124.01,-422.68 186,-664.23 -92.99,60.39 -217,0 -155,-120.77 86.81,-169.04 1012.49,-55.04 1344.57,-576.54 -862.11,-44.98 -2045.68,-638.16 -2119.6,-782.12 -93.01,-241.53 -372.01,-362.3 -403.01,-815.18 0,-60.39 62.01,-301.94 31,-332.13 -31,-60.38 -279.02,-90.56 -279.02,0 -30.99,60.39 -61.99,513.27 0,664.24 62.01,211.35 -93,241.54 -216.99,241.54 31.01,30.19 92.99,0 92.99,0 0,0 -61.98,30.19 -92.99,0 -31,30.19 -93.01,0 -93.01,0 0,0 62.01,30.19 93.01,0 -124.01,0 -279.02,-30.19 -216.99,-241.54 61.99,-150.97 30.98,-603.85 0,-664.24 0,-90.56 -248.02,-60.38 -279.02,0 -31,30.19 31,271.74 31,332.13 -31,452.88 -310.02,573.65 -403.03,815.18 -424.14,572.22 -1713.89,654.18 -2009.82,827.1 479.3,404.87 924.57,312.15 1234.81,531.56 62.01,120.77 -62.01,181.16 -155.01,120.77 31,241.55 155.01,362.3 186.01,664.23 31.01,271.72 155.01,573.66 155.01,875.57 0,181.16 30.98,301.93 61.98,452.9 155.02,483.06 465.03,754.8 682.04,1086.93 248.01,422.68 310.01,845.37 527.01,1147.3 31.01,90.58 124.01,150.97 186.01,241.53 62.01,-90.56 155,-150.95 186,-241.53 217.01,-301.93 279.01,-724.62 527.02,-1147.3 217.01,-332.13 527.01,-603.87 682.02,-1086.93z" id="Trapezius"><title>Тахтапушт</title></path>  
                                           <path class="body_part" d="M12125.28 8199.12c0,181.16 -31,301.93 -62.01,452.89 124.01,30.2 217.01,60.39 279.01,60.39 124.01,-30.19 279.01,-90.58 341.02,-150.96 248.01,-211.35 310.01,-634.05 434.01,-905.78 0,-30.19 31,-60.38 31,-90.57 124.01,-181.16 248.01,-271.73 372.02,-271.73 -186.01,-90.58 -496.02,-211.35 -620.02,-332.12 -62.01,-30.19 -310.02,-211.34 -434.02,-301.92 -62,241.54 -155.01,362.31 -186.01,664.23 -31,271.73 -155,573.65 -155,875.57z" id="Infraspinatus right"><title>Зеркитфи рост</title></path>
                                           <path class="body_part" d="M7816.13 7293.36c124,0 248,90.57 372.01,271.73 0,30.19 31,60.38 31,90.57 124,271.73 186.01,694.43 434.02,905.78 62,60.38 217.01,120.77 341.01,150.96 62.01,0 155.01,-30.19 279.01,-60.39 -31,-150.96 -62,-271.73 -62,-452.89 0,-301.92 -124,-603.84 -155,-875.57 -62.01,-301.92 -155.02,-422.69 -186.01,-664.23 -155.01,90.58 -372.02,271.73 -434.02,301.92 -124,120.77 -434.01,241.54 -620.02,332.12z" id="Infraspinatus left"><title>Зеркитфи чап</title></path> 
                                           <path class="body_part" d="M13117.31 7655.66c-124,271.73 -186,694.43 -434.01,905.78 -62.01,60.38 -217.01,120.77 -341.02,150.96 186.01,30.19 527.02,60.39 682.03,30.19 155.01,-30.19 310.01,-90.58 403.01,-90.58 -31,-30.19 -62,-332.12 0,-573.66 -31,-241.53 -248,-362.3 -279.01,-513.26 0,30.19 -31,60.38 -31,90.57z" id="Teres right"><title>Зеркитфи рост</title></path> 
                                           <path class="body_part" d="M8219.14 7655.66c0,-30.19 -31,-60.38 -31,-90.57 -31,150.96 -248.01,271.73 -279.01,513.26 62.01,241.54 31,543.47 0,573.66 93.01,0 248.01,60.39 403.02,90.58 155,30.2 496.02,0 682.02,-30.19 -124,-30.19 -279.01,-90.58 -341.01,-150.96 -248.01,-211.35 -310.02,-634.05 -434.02,-905.78z" id="Teres left"><title>Зеркитфи чап</title></path>
                                           <path class="body_part" d="m 9452.2583,3257.2452 c 0,-30.2162 221.134,446.3503 221.134,416.1341 308.9763,205.1476 505.5027,217.9087 490.1377,473.1622 57.751,268.7777 -58.964,584.4835 -40.543,614.6997 -55.269,0 -113.59,202.3414 -205.7019,232.5576 -92.106,30.2261 -179.8793,385.1548 -290.4063,354.9386 73.685,-30.2162 17.1398,-617.7124 53.9828,-678.1447 -75.6093,-49.3628 -254.9886,-999.4829 -228.6033,-1413.3475 z" id="Neck left"><title>Қисми чапи гардан</title></path>
                                           <path class="body_part" d="m 11864.085,3099.1531 c 0,-31.9708 -131.808,351.0352 -266.95,582.5912 -411.974,209.9113 -393.151,237.7124 -464.04,324.5624 -52.768,284.386 53.877,618.4253 37.045,650.3962 50.501,0 103.79,214.0917 187.955,246.0625 84.159,31.9815 164.359,407.5213 265.35,375.5505 -67.327,-31.971 -15.661,-653.5839 -49.325,-717.5255 69.086,-52.2295 232.989,-956.1679 289.965,-1461.6373 z" id="Neck right"><title>Қисми рости гардан</title></path>
                                           style="clip-rule:evenodd;fill:#2b2a29;fill-opacity:0.501961;fill-rule:evenodd;stroke:#ff8080;stroke-width:0.758282;stroke-miterlimit:22.9256;stroke-opacity:0.501961;image-rendering:optimizeQuality;shape-rendering:geometricPrecision;text-rendering:geometricPrecision" />  
                                           <path class="body_part" d="M13024.32 8742.59c-155.02,30.19 -496.02,0 -682.03,-30.2 -62.01,0 -155.01,-30.19 -279.02,-60.37 -155.01,483.06 -465.01,754.8 -682.02,1086.93 -248.01,422.68 -310.01,845.37 -527.02,1147.3 341.02,211.33 341.02,301.91 589.01,513.27 279.02,241.52 434.04,543.45 465.02,905.76 0,362.31 62.02,664.23 403.02,815.2 107.79,-236.87 363.46,-247.92 487.45,-489.47 126.52,-328.6 -420.66,-1151.45 102.76,-2275.95 124.01,-271.74 464.26,-999.42 618.84,-1491.7 -31,-30.19 -62,-120.77 -93.01,-211.34 -93,0 -247.99,60.37 -403,90.57z" id="Latissimus Dorsi right"><title>Камари рост</title></path>
                                           <path class="body_part" d="m 11648.983,11588.226 c -130.95,-60.594 -495.027,-648.682 -766.819,-678.88 -251.306,283.174 -249.437,223.074 -400.316,-11.087 -369.835,282.354 -524.6651,435.191 -841.7531,767.301 -281.1583,503.881 -147.8883,782.386 -249.9667,960.07 l 165.3867,259.314 274.0348,244.433 349.4553,278.447 476.934,148.067 414.058,-127.364 338.653,-197.143 312.916,-274.352 215.758,-309.263 -74.219,-638.32 z" id="Loin back"><title>Миён</title></path>
                                           <path class="body_part" d="M9273.17 8652.02c-124,30.18 -216.99,60.37 -278.99,60.37 -186.01,30.2 -527.02,60.39 -682.03,30.2 -155.01,-30.2 -310.02,-90.57 -403.03,-90.57 -30.98,90.57 -61.98,181.15 -92.99,211.34 92.99,483.07 341.01,1117.11 465.02,1388.85 479.1,1197.36 -59.72,1917.03 186.59,2411.81 124.01,241.55 588.44,154.54 557.44,456.46 341,-150.97 403.01,-452.89 403.01,-815.2 30.99,-362.31 186.01,-664.24 465.01,-905.76 248.02,-211.36 248.02,-301.94 589.02,-513.27 -217,-301.93 -279,-724.62 -527.01,-1147.3 -217.01,-332.13 -527.02,-603.87 -682.04,-1086.93z" id="Latissimus Dorsi Left"><title>Камари чап</title></path> 
                                           <path class="body_part" d="M13520.33 7293.36c217.01,90.56 434.01,120.75 651.02,271.72 93.01,60.39 155.02,120.77 248.02,181.16 186,120.77 145.47,87.12 300.47,177.69 121.42,-117.74 -46.43,-970.09 -263.45,-1302.2 -217.01,-362.32 -521.52,-569.14 -800.54,-659.72 -478.61,505.66 -1539.5,494.78 -1189.57,697.31 124,90.58 372.02,271.72 434.03,301.92 124.01,120.77 434.01,241.54 620.02,332.12z" id="Deltoid back right"><title>Китфи рост</title></path>  
                                           <path class="body_part" d="M7165.11 7565.08c217,-150.97 434.01,-181.16 651.02,-271.72 186,-90.58 496.02,-211.35 620.03,-332.12 61.98,-30.2 279,-211.34 434.01,-301.92 351.93,-187.53 -756.5,-292.49 -1079.8,-652.33 -1046.85,89.96 -1477.92,1439.35 -1338.29,2010.99 123.99,-90.58 279.02,-150.97 465.02,-271.74 93,-60.39 155,-120.77 248.01,-181.16z" id="Deltoid back left"><title>Китфи чап</title></path>
                                           <path class="body_part" d="m 7909.12,8078.35 c -30.98,-120.76 14.4679,-673.0714 -78.5421,-733.4614 -248.02,-181.16 -758.4779,340.9614 -913.4779,401.3514 -186,120.77 -341.03,181.16 -465.02,271.74 -7.1039,5.8939 -428.4695,945.5761 -454.8006,1073.7834 -119.1838,424.1445 378.1071,1445.2666 907.1652,1251.6186 302.538,-432.2918 671.7784,-850.2609 921.2414,-1308.0143 31.01,-30.19 52.454,-292.7777 83.434,-383.3477 31,-30.21 62.03,-332.13 0,-573.67 z" id="Triceps back left"><title>Трисепси чап</title></path>
                                           <path class="body_part" d="m 6932.2484,10368.1 c -251.0187,21.937 -423.9892,-47.241 -439.944,-126.358 -523.1769,-361.9341 -480.6301,-1062.3662 -554.6199,-1029.7462 -4.2392,2.123 -66.4039,964.7262 -82.1168,1010.8962 -13.6865,213.558 53.3258,1196.183 544.7209,1021.711 272.0264,-390.63 317.9176,-461.015 531.9598,-876.503 z" id="Elbow back left"><title>Оринҷи чап</title></path>
                                           <path class="body_part" d="m 6419.5245,11246.844 c -906.21,154.38 -414.9349,-2128.383 -476.9449,-2037.8026 C 5442.4111,10287.681 4414.6295,10991.717 3248.85,12948.9 c 0,374.84 447.9233,498.575 663.4433,513.565 93.01,-211.35 398.0274,-285.444 745.7945,-653.663 169.8953,-174.939 635.5492,-422.304 946.1499,-695.047 411.0952,-360.989 672.4878,-746.117 815.2868,-866.911 z" id="Forearm back left"><title>Дасти чап</title></path>
                                           <path class="body_part" d="m 3893.1404,13466.939 c -649.4402,-82.119 -645.7675,-622.05 -707.7775,-531.47 -506.9256,747.543 -438.9656,-176.383 -1395.275,1314.56 -111.8559,357.152 -0.217,750.821 100.3328,724.48 47.3644,-12.407 161.3386,-720.314 191.4427,-652.767 20.2822,45.51 -185.8823,697.726 -159.0876,739.916 67.9262,106.953 182.7278,457.168 278.8079,306.967 114.2272,-178.571 -44.1255,-674.622 187.4984,-776.941 21.8175,-9.638 -92.8173,129.088 -129.9729,289.787 -45.9662,198.806 -18.1586,431.242 -0.2936,457.999 193.4537,289.746 222.6845,183.043 289.315,187.677 180.8523,-231.621 -183.0833,-278.687 157.9267,-761.777 45.3584,-46.705 40.7837,649.597 265.5654,692.996 266.9253,51.536 -80.9933,-268.18 130.8534,-631.528 150.112,-257.463 474.0883,-605.042 495.6743,-715.972 59.7262,-306.932 152.191,-523.133 294.99,-643.927 z" id="Hand back left"><title>Дасти чап</title></path>
                                           <path class="body_part" d="m 16855.313,13854.739 c 544.773,-82.122 603.805,-641.188 655.821,-550.605 19.681,136.201 191.48,190.543 232.163,222.291 146.938,114.669 520.23,211.304 938.238,987.21 136.831,223.383 181.746,464.173 -174.944,972.966 -23.893,34.082 -106.667,-844.572 -131.921,-777.023 -17.012,45.513 121.892,693.561 133.448,739.949 29.026,116.513 -325.76,448.566 -334.211,278.312 -9.813,-197.691 137.352,-645.983 -56.941,-748.307 -18.302,-9.638 63.523,119.538 94.692,280.244 38.558,198.814 -104.779,524.904 -128.76,544.023 -219.611,175.086 -153.349,73.156 -209.241,77.79 -151.705,-231.631 277.805,-307.367 -84.694,-800.033 -38.049,-46.707 70.906,587.51 -308.769,707.359 -219.103,69.163 -3.73,-201.299 -18.982,-512.105 -14.048,-286.27 -464.572,-705.406 -482.68,-816.341 -50.1,-306.944 -3.434,-484.931 -123.219,-605.73 z" id="Hand back right"><title>Дасти рост</title></path>
                                           <path class="body_part" d="m 13407.012,8274.7707 c 28.336,-126.3781 -80.123,-880.0692 4.946,-943.2687 226.846,-189.588 815.355,316.2813 957.123,379.4807 170.12,126.3886 228.512,128.0946 341.916,222.8886 -7.836,307.1815 305.886,1224.2861 435.086,1363.2357 109.009,443.8764 -403.163,1550.727 -887.056,1348.071 -276.709,-452.403 -614.428,-889.8169 -842.595,-1368.8667 -28.363,-31.5946 -28.864,-220.3951 -57.2,-315.1781 -28.352,-31.6155 -8.954,-433.5855 47.78,-686.3625 z" id="Triceps back right"><title>Трисепси рост</title></path>
                                           <path class="body_part" d="m 14175.125,10651.392 c 242.066,23.262 408.868,-50.09 424.253,-133.981 504.519,-383.777 463.49,-1126.4769 534.842,-1091.8885 4.087,2.2511 64.036,1022.9435 79.188,1071.8995 13.197,226.447 -51.425,1268.367 -525.295,1083.366 -262.325,-414.202 -306.58,-488.834 -512.988,-929.396 z" id="Elbow back right"><title>Оринҷи рост</title></path>
                                           <path class="body_part" d="m 14706.146,11557.186 c 785.426,156.609 359.629,-2159.1088 413.375,-2067.2203 541.617,945.5553 1608.095,2470.6073 2334.697,3793.8483 0,380.25 -440.93,540.046 -627.726,555.252 -80.613,-214.401 -298.123,-207.308 -593.682,-697.372 -147.252,-177.465 -550.841,-428.402 -820.042,-705.082 -356.304,-366.199 -582.857,-756.888 -706.622,-879.426 z" id="Forearm back right"  id="Forearm back right"><title>Дасти рост</title></path>
                                           <path class="body_part" d="m 11685.351,16819.532 c 99.574,0 165.95,0 265.515,-37.46 33.188,0 66.386,0 99.575,0 431.464,-74.919 896.105,-374.622 1028.868,-936.568 132.752,-636.841 33.188,-1236.259 0,-1423.571 -66.387,-187.31 -331.901,-936.568 -995.681,-1535.962 -431.465,262.23 -1427.125,936.557 -1393.937,2622.371 33.188,561.945 165.941,674.325 199.129,824.177 66.375,149.851 298.702,449.553 796.531,487.013 z" id="buttocks back right"><title></title></path> 
                                           <path class="body_part" d="m 9181.6717,12740.909 c -679.038,616.893 -950.6511,1388.024 -1018.5517,1580.803 -33.9392,192.781 -135.801,809.686 0,1465.131 135.8121,578.352 611.1267,886.804 1052.502,963.912 33.9502,0 67.9005,0 101.8507,0 101.8508,38.553 169.7623,38.553 271.613,38.553 509.2753,-38.553 746.9273,-347.006 780.8783,-501.232 67.911,-154.226 203.723,-269.887 203.723,-848.239 101.84,-1735.03 -950.64,-2429.041 -1392.0153,-2698.928 z" id="buttocks back left"><title></title></path>
                                           <path class="body_part" d="m 10428.289,18246.124 c 0,0 206.685,-1101.985 84.23,-1653.05 -341,30.19 -1107.717,598.21 -2694.0464,-48.602 190.3121,3058.822 677.0027,2670.149 801.4621,4207.236 595.666,488.059 1506.6993,129.061 1709.6033,26.093 65.715,-545.943 20.116,-1566.133 98.751,-2531.677 z" id="hamstring back left"><title>Рони чап</title></path>
                                           <path class="body_part" d="m 10199.238,21518.764 c 0,0 80.619,-233.599 134.949,-722.55 -341.0001,30.19 -947.1859,450.332 -1721.2571,-14.916 -18.147,120.87 28.9153,-61.031 21.2342,301.399 56.767,270.796 67.7194,103.362 -10.8986,756.111 299.4304,516.727 1559.4565,336.751 1652.4665,95.221 -71.306,-128.261 -93.015,-261.98 -76.494,-415.265 z" id="Knee back left"><title>Зонуи чап</title></path>
                                           <path class="body_part" d="m 10257.87,21997.126 c 0,0 -1146.2125,475.002 -1629.3322,-139.303 -137.8029,1243.714 83.7551,1748.112 56.2451,2082.172 0,214.35 445.8872,1447.941 433.1072,1901.851 28.18,145.83 1068.7449,1З73.53 1101.3849,52.76 74.358,-1147.516 209.659,-1618.242 253.462,-2599.658 21.106,-107.725 -15.677,-353.671 -48.297,-534.831 -50.906,-240.836 -82.218,-495.221 -166.57,-762.991 z" id="Calf back left"><title>Cоқи пои чап</title></path>
                                           <path class="body_part" d="m 10216.688,25914.037 c 0,0 -816.9694,154.319 -1090.8298,-57.615 70.6776,455.394 123.8379,921.673 119.7197,1384.028 15.974,50.311 338.2584,599.781 1140.3521,395.664 -39.076,-242.993 -43.604,-553.51 -186.004,-1260 -12.609,-130.497 36.461,-404.694 16.762,-462.077 z" id="Ankle back left"><title>Пои чап</title></path>
                                           <path class="body_part" d="m 10399.085,27611.15 c 0,0 -726.1881,307.215 -1152.9443,-396.852 -125.2201,675.182 310.1796,620.659 306.0614,1083.014 15.974,50.311 99.3588,184.096 609.9959,147.209 61.261,-18.427 515.421,0.737 416.023,-457.297 -12.609,-130.497 -49.543,-242.243 -179.136,-376.074 z" id="Sole back left"><title>Кафи пои чап</title></path>
                                           <path class="body_part" d="m 8235.4164,28104.752 c 0,0 195.8719,-188.369 507.9058,-260.969 83.1676,-19.35 99.5205,-89.55 149.2798,-161.582 98.3326,-142.349 223.1736,-348.013 334.9127,-440.553 -62.7207,756.289 275.8738,424.723 360.563,1170.891 -13.9795,50.312 -205.2024,-52.398 -854.7959,153.97 -338.1895,-23.04 -413.9029,-87.106 -573.5497,-78.914 11.0347,-130.501 -132.3274,-124.001 75.6843,-382.843 z" id="Sole back left"><title>Кафи пои чап</title></path>
                                           <path class="body_part" d="m 10784.485,18258.944 c 0,0 -205.114,-1095.853 -83.588,-1643.854 338.406,30.022 1032.403,680.887 2606.671,37.672 -188.867,3041.805 -604.965,2569.29 -728.477,4097.827 -591.138,485.342 -1495.245,128.341 -1696.606,25.948 -65.216,-542.907 -19.961,-1557.421 -98,-2517.593 z" id="hamstring back right"><title>Рони рост</title></path>
                                           <path class="body_part" d="m 11011.797,21513.376 c 0,0 -80.007,-232.299 -133.926,-718.528 338.409,30.022 939.985,447.825 1708.17,-14.833 18.011,120.195 -28.694,-60.692 -21.072,299.72 -56.336,269.289 -67.206,102.787 10.816,751.906 -297.155,513.852 -1480.707,334.876 -1573.011,94.691 70.764,-127.547 25.416,-260.522 9.023,-412.956 z" id="Knee back right"><title>Зонуи рост</title></path>
                                           <path class="body_part" d="m 10996.291,21951.184 c 0,0 1112.823,473.462 1602.009,-138.849 139.533,1239.679 87.201,1685.104 -9.173,2075.417 0,213.654 -451.482,1443.244 -438.543,1895.682 -28.536,145.356 -1082.163,172.966 -1115.213,52.588 -75.289,-1143.793 -212.29,-1612.994 -256.644,-2591.226 -21.371,-107.376 15.874,-352.522 48.906,-533.096 51.543,-240.054 83.249,-493.613 168.658,-760.516 z" id="Calf back right"><title>Соқи пои рост</title></path>
                                           <path class="body_part" d="m 11070.927,25845.972 c 0,0 810.756,153.461 1082.536,-57.294 -70.143,452.861 -122.898,916.543 -118.81,1376.327 -15.852,50.031 -335.687,596.444 -1131.684,393.464 38.779,-241.643 43.273,-550.432 184.591,-1252.99 12.513,-129.77 -36.185,-402.444 -16.633,-459.507 z" id="Ankle back right"><title>Пои рост</title></path>
                                           <path class="body_part" d="m 10909.242,27536.709 c 0,0 477.695,298.328 1107.957,-292.606 112.033,676.657 -315.734,383.116 -350.271,980.265 -14.293,50.421 -88.895,184.5 -545.748,147.53 -54.809,-18.467 -461.135,0.739 -372.204,-458.296 11.281,-130.783 44.322,-242.773 160.266,-376.893 z" id="Sole back right"><title>Кафи пои рост</title></path>
                                           <path class="body_part" d="m 12872.539,28076.044 c 0,0 -181.62,-181.89 -470.95,-251.993 -77.116,-18.685 -92.278,-86.47 -138.417,-156.022 -91.179,-137.456 -206.935,-336.045 -310.546,-425.404 58.158,730.278 -255.798,410.118 -334.327,1130.623 12.963,48.581 190.273,-50.597 792.6,148.675 313.583,-22.248 574.906,-45.887 627.378,-133.536 -10.234,-126.015 27.137,-62.402 -165.738,-312.343 z" id="Foot back right"><title>Кафи пои рост</title></path>  
                                           <path class="body_part" d="M11870.04 2453.57c124,529.6 -189.47,998.47 -220.47,1154.24 -62.01,155.76 -396.68,193.96 -980.34,555 -492.65,-434.8 -1282.74,-56.54 -1251.73,-1458.46 31,-467.32 154.99,-560.78 185.99,-685.4 603.89,-719.86 2002.02,-562.27 2266.55,434.62z" id="Back of Head"><title>Пушти сар</title></path> 
                                           <path class="body_part" d="m 12105.776,3332.0066 c 0,-31.3883 -128.708,-251.1091 -258.254,-23.7726 -64.573,262.475 -64.962,344.0197 -87.574,435.9211 -50.584,279.2037 -46.832,349.0819 -42.353,343.0161 l 31.127,25.9645 38.825,1.5675 41.178,0.592 43.345,-21.0071 c 121.188,-220.151 196.26,-291.6161 233.706,-762.2815 z" id="Ear right"><title>Гӯши рост</title></path>
                                           <path class="body_part" d="m 9176.7121,3327.0826 c 0,-31.0401 112.4079,-248.3233 225.5478,-23.5089 56.3952,259.563 56.735,340.203 76.4833,431.0848 44.1779,276.1061 40.901,345.2091 36.9893,339.2106 l -27.185,25.6764 -33.9081,1.5501 -35.9631,0.5854 -37.8556,-20.7739 c -105.8403,-217.7086 -171.405,-288.3809 -204.1086,-753.8245 z" id="Ear left"><title>Гӯши чап</title></path>
                                           <image xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" width="2000"  xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="/images/icons/rotate.svg" class="rotate_body" onclick="$('.man_body_structure').show();$(this).parent().parent().hide();" show_object="man_back_body_structure" x="15126.415" y="25255.762"/>
                                           </g>
                                        </svg>
                                        
                                        <div class="inner_parts_container">
                                        <svg class="inner_parts"
                                           xml:space="preserve"
                                           version="1.1"
                                           style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd"
                                           viewBox="0 0 21000 29700"
                                           id="svg33"
                                           xmlns:xlink="http://www.w3.org/1999/xlink"
                                           xmlns="http://www.w3.org/2000/svg"
                                           xmlns:svg="http://www.w3.org/2000/svg"> <defs
                                           id="defs1"> 
                                           <style type="text/css" id="style1">   
                                               <![CDATA[
                                                    .body_part {fill-opacity:0.000;}
                                                ]]>  
                                            </style>   
                                            <clipPath id="id0">    
                                                <rect x="1620.41" y="1571.23" width="17577.7" height="27170.1" id="rect1" />   
                                            </clipPath>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          </defs><g
                                           id="Слой_x0020_1">
                                           <metadata
                                           id="CorelCorpID_0Corel-Layer" />                                                                                                                                                                                                                  <image
                                           width="20714.863"
                                           height="27281.467"
                                           preserveAspectRatio="none"
                                           xlink:href="/images/body_structure/inner.png"
                                           id="image1"
                                           x="226.39847"
                                           y="1080.689"
                                           style="clip-rule:evenodd;fill-rule:evenodd;image-rendering:optimizeQuality;shape-rendering:geometricPrecision;text-rendering:geometricPrecision" /><g
                                           id="g33"
                                           style="clip-rule:evenodd;fill-rule:evenodd;image-rendering:optimizeQuality;shape-rendering:geometricPrecision;text-rendering:geometricPrecision"
                                           transform="matrix(2.30103,0,0,2.30103,-13348.407,-8090.5453)"><path
                                             id="Lungs right"
                                             class="body_part"
                                             d="m 9005.1699,5968.5197 c 303.7207,-326.8498 903.1779,-529.3837 1031.0631,53.3044 -31.983,735.4635 147.856,1009.0317 122.394,1308.7489 12.834,337.3048 -23.404,903.8413 -113.289,1043.0505 -89.8627,139.2091 -186.5884,254.3512 -404.7705,259.5673 -670.7432,16.0599 -1104.7509,292.2133 -1207.4476,431.4225 -152.295,-43.8561 -143.8304,-39.6924 -219.2344,-157.8543 -423.6213,-500.947 -85.3099,-1947.6239 791.2615,-2938.2393 z"><title
                                               id="title1-2">Шуш</title></path><path
                                             id="Lungs left"
                                             class="body_part"
                                             d="m 10785.475,5860.7147 c 152.203,-222.6889 292.076,-169.4073 543.842,-172.9533 246.344,149.5039 552.055,367.5716 711.35,575.5731 631.417,1023.2387 682.251,1854.7187 608.082,2164.9595 111.253,258.126 -159.341,821.3453 -424.353,559.4903 -248.838,-245.8866 -722.24,-456.1301 -979.794,-461.2089 -257.532,-5.0788 -436.273,-106.5631 -494.725,-202.5567 -181.029,-297.3608 -141.657,-2020.6944 35.62,-2463.304 z"><title
                                               id="title2-7">Шуш</title></path><path
                                             id="Iecur"
                                             class="body_part"
                                             d="m 10137.851,9754.3645 c -263.9368,148.6118 -654.2028,101.3013 -798.079,296.6975 -453.6136,174.166 -391.6386,383.7 -765.2956,488.524 -45.0457,-100.134 -225.8231,-636.4496 -251.7661,-810.0664 -25.9659,-173.6168 -211.7992,-397.9299 130.2412,-815.2828 454.0025,-398.662 1145.4041,-365.2381 1252.9737,-350.0246 311.2248,-92.4248 810.4558,-165.9986 974.6008,-156.3901 799.887,46.853 1138.244,176.5451 1175.054,266.5906 33.538,81.9699 -769.437,520.37 -901.325,680.2603 -295.737,113.7008 -252.933,269.5876 -816.427,399.6686 z"><title
                                               id="title3-3">Ҷигар</title></path><path
                                             id="Innet Stomach"
                                             class="body_part"
                                             d="m 10950.183,8667.8012 c -7.893,235.6832 50.719,285.8763 139.964,253.459 238.726,-254.397 735.555,-312.5285 1021.248,75.3582 160.76,218.2735 221.614,1146.8226 -725.512,1498.5626 -678.681,283.406 -732.878,143.327 -1270.818,42.621 -30.084,1.579 -67.946,-63.942 -83.937,-127.908 -111.8937,195.396 -297.6812,17.364 -295.7138,56.851 0,49.735 -26.7208,173.273 -47.9511,149.229 59.9389,53.305 37.8851,122.921 63.9196,156.322 28.2993,36.306 88.4212,53.51 175.8359,92.379 -475.5531,28.413 -607.4415,-447.666 -551.4833,-575.574 227.7906,-433.4581 1354.7557,-447.665 1450.6577,-628.8771 231.336,-244.5368 170.299,-391.8674 -35.369,-534.5082 -80.505,-243.553 -52.778,-360.2508 -67.991,-477.6349 120.038,8.3503 200.246,18.119 227.173,19.6975 z"><title
                                               id="title4-4">Меъда</title></path><path
                                             id="Cordis"
                                             class="body_part"
                                             d="m 11249.466,7639.3952 c -160.432,-23.3966 -87.837,3.3362 -142.589,-35.4286 222.793,-51.4855 63.565,-147.5903 62.383,-125.0331 37.129,4.52 -160.496,-19.7375 -183.346,-40.0993 -34.287,0 63.739,-120.7068 -19.112,-170.4703 59.979,-22.6433 -286.467,120.3409 -179.519,-250.712 -12.793,-10.0087 -62.21,-48.6443 -87.859,-20.0604 -26.961,30.0906 -30.284,127.7236 -45.831,127.0349 -10.496,-0.4735 13.469,-133.1262 7.653,-133.7289 -48.258,-4.8213 -87.224,-23.0953 -87.857,10.0302 -2.472,130.5218 -41.262,198.9037 -52.545,-0.086 44.541,26.9051 -62.056,-46.7071 -73.514,10.1163 -53.462,13.3879 80.226,180.5006 -183.347,133.7073 -27.857,-39.023 1.203,-48.1923 -80.204,-66.8536 0,0 -87.859,10.0301 -94.44,62.2259 -2.165,17.1331 33.259,50.2802 24.577,65.9712 -6.931,12.57 -58.754,-3.4008 -67.653,8.8464 -13.907,19.1349 -25.081,40.5082 -33.74,61.7525 -3.804,9.3414 59.498,36.1173 56.655,45.2219 -4.679,14.8731 -40.867,-5.2519 -68.747,16.7027 -19.8322,15.6264 -12.5507,40.6374 -11.4574,50.151 8.8776,45.8247 12.5944,-4.3048 72.5734,36.7845 69.621,75.0975 2.843,113.1734 6.057,181.5984 -16.531,16.9609 -13.141,29.3803 -30.285,54.8217 -64.4826,139.4327 -227.8878,-45.8893 -241.6853,132.2868 -8.5715,30.5425 176.9403,8.9969 166.5977,69.1997 3.8046,36.763 -139.4837,-47.1592 -139.7462,68.468 2.2304,71.9117 88.339,44.856 139.7462,35.1487 -79.8112,403.0806 166.7066,498.0877 604.2246,635.6263 179.959,56.5651 492.709,126.712 679.817,-29.4234 96.626,-75.4632 106.291,-260.0749 12.42,-440.9198 -35.402,-68.2097 -7.216,-99.6563 -26.458,-157.9434 -28.514,-86.3329 -97.304,-187.3668 -112.654,-194.5557 -21.188,-108.6103 68.507,-54.0254 114.228,-54.0254 70.081,0 68.2,-75.7 15.635,-86.376 z"
                                             style="clip-rule:evenodd;fill-rule:evenodd;stroke-width:2.16944;image-rendering:optimizeQuality;shape-rendering:geometricPrecision;text-rendering:geometricPrecision"><title
                                               id="title5-4">Дил</title></path><path
                                             id="Intestinum parvum"
                                             class="body_part"
                                             d="m 11300.505,11306.987 c 79.453,-45.618 -170.391,342.91 453.018,261.191 177.118,158.953 48.112,330.099 19.995,422.798 113.655,172.976 -3.889,212.051 -36.169,294.067 263.617,-44.978 483.743,537.322 -319.506,640.362 227.791,458.326 -367.663,639.515 -544.689,426.503 -131.087,-39.738 -159.547,-134.061 -250.576,-145.82 27.682,6.588 -71.927,827.819 -792.7029,681.655 -282.3074,-152.272 -126.3063,-386.559 -182.3788,-393.88 0,0 -98.0298,53.51 -184.1175,-78.927 -243.5074,-549.928 160.5995,-560.085 20.2465,-759.554 -100.6149,-64.628 -220.241,-101.118 -347.6683,-53.281 -95.925,-10.661 -315.7084,-266.477 -202.122,-483.377 -246.7559,72.75 -353.3647,-511.448 -8.1444,-532.655 -99.3109,-167.761 -54.2195,-122.12 -54.2195,-122.12 -24.822,-90.503 284.4579,157.557 368.3266,-93.752 121.6621,66.207 317.6073,-42.872 359.8161,-20.795 0,225.159 234.8597,190.82 307.6328,165.495 114.2274,-39.738 424.9254,77.188 546.5874,10.958 12.422,-70.714 -29.397,87.781 538.329,-82.313 86.774,-25.989 194.343,-94.941 308.365,-136.532 z"><title
                                               id="title6-3">Рӯдаи борик</title></path><path
                                             id="Intestinum magnum"
                                             class="body_part"
                                             d="m 11872.234,10191.781 c 76.228,-79.865 387.018,-0.252 373.543,127.564 -6.726,63.806 41.065,132.095 -30.77,187.275 -2.791,53.716 -68.426,263.113 -165.747,297.681 61.06,86.797 35.551,100.844 -19.972,170.551 31.96,75.496 52.572,71.95 -7.984,163.437 107.295,135.32 72.338,249.73 31.96,302.005 58.886,53.716 159.638,147.101 51.954,280.683 31.846,-49.782 146.805,162.91 89.062,236.964 29.764,79.888 105.579,141.131 2.951,228.248 123.79,117.476 122.943,325.546 11.896,398.159 59.939,142.114 -34.911,241.311 -103.909,287.798 43.971,88.81 -13.681,217.747 -107.913,270.022 91.922,78.172 37.634,241.952 -123.881,291.344 39.944,234.494 -176.659,269.702 -223.81,284.229 8.007,255.816 -376.905,296.469 -447.574,255.816 -79.933,92.379 -475.553,42.643 -516.824,-111.551 50.331,116.469 67.1,48.844 41.248,154.194 -42.026,171.329 -87.003,213.63 -343.687,163.437 -167.852,53.304 -437.2107,50.719 -312.735,-479.283 52.161,-222.162 116.927,-376.951 552.513,-494.198 238.795,51.177 284.206,205.234 595.454,10.661 42.048,-87.117 124.727,-142.32 235.774,-198.965 -8.418,-76.959 29.238,-190.614 131.889,-248.7 -13.452,-81.307 -27.545,-173.045 59.939,-255.793 -15.122,-60.991 17.478,-241.311 67.946,-287.798 -42.049,-82.77 -136.83,-181.166 -106.541,-274.094 -40.378,-53.716 -105.991,-220.722 0,-370.271 -45.434,-76.96 -67.328,-145.203 -20.2,-239.596 -16.609,-11.095 -45.595,-79.201 -43.719,-94.392 -25.234,24.708 -153.439,45.366 -242.615,59.893 -116.103,69.685 -246.321,158.152 -349.59,131.774 -58.887,42.117 -168.241,68.266 -217.038,62.456 -45.412,21.779 -122.829,34.865 -225.457,8.716 -144.677,37.748 -244.034,100.523 -289.445,83.114 -74.032,15.968 -264.6008,-47.654 -311.7283,-78.173 -243.7819,53.305 -288.9877,-14.55 -327.6963,-31.982 -75.9301,99.471 -299.9459,110.269 -343.6875,71.057 -459.5846,-220.287 -239.7783,103.04 -342.5895,108.416 42.0487,113.266 90.6404,133.97 53.6247,180.434 33.6527,65.338 28.9857,197.478 -13.0859,275.879 35.2084,122.715 24.7305,203.312 16.3345,249.753 53.8535,43.559 63.6908,121.983 63.6908,145.203 50.4676,-20.338 394.0865,50.216 469.7879,141.703 75.7014,91.487 40.1728,183.019 -11.9878,230.948 -52.1834,47.905 -155.8639,401.475 23.9756,518.722 -140.5589,50.697 -387.6351,28.437 -451.5775,-81.718 -183.843,60.397 -382.3962,-68.747 -471.5724,-177.643 -161.5147,14.504 -379.7653,-196.243 -278.0065,-361.463 -56.37,-42.987 -145.1802,-173.114 -89.6566,-363.34 -62.2495,-119.054 -35.0025,-157.305 -21.5506,-205.233 -28.5968,-59.55 -28.5968,-182.974 26.9039,-254.123 -21.8708,-81.306 -11.7819,-214.91 68.9983,-317.996 -55.5235,-98.716 -75.7014,-238.131 79.0873,-384.798 -25.2338,-123.401 -16.815,-171.329 16.8149,-226.532 37.9994,-62.135 108.5305,-93.02 277.3201,-92.86 131.2249,-79.865 188.7845,-137.653 327.6963,-113.701 99.9057,-71.057 257.4625,-103.383 385.9193,-79.476 117.773,5.811 159.8445,20.338 242.2719,91.487 77.3943,-15.968 180.297,20.338 180.297,20.338 105.9911,17.41 95.3531,-11.279 167.6915,29.375 50.4679,2.905 49.1639,-2.448 77.7829,19.331 47.105,-17.41 112.58,-89.062 216.878,-45.503 84.098,-17.433 229.713,-78.332 271.761,-71.057 53.831,-46.464 -15.762,-40.379 155.864,-46.19 75.702,-53.739 175.218,36.512 267.758,24.868 15.144,-36.307 166.502,-171.1 351.122,-237.628 40.379,-88.581 30.427,-295.165 136.418,-334.376 35.369,-87.141 191.05,-106.632 438.401,-4.965 z"><title
                                               id="title7-0">Рӯдаи ғафс</title></path><path
                                             id="Ureteres left"
                                             class="body_part"
                                             d="m 11212.93,10969.865 c -11.599,137.608 -622.312,317.607 -414.493,1422.564 173.411,1122.71 1039.024,1772.886 347.668,2135.288 29.26,22.053 -6.291,56.004 11.988,81.718 851.2,-394.361 12.72,-1149.248 -101.096,-1743.878 -318.522,-725.374 -158.677,-1581.631 183.043,-1695.629 -89.382,-97.572 -27.133,-200.086 -27.133,-200.086 z"><title
                                               id="title8-4">Роҳи шоша</title></path><path
                                             id="Ureteres right"
                                             class="body_part"
                                             d="m 9523.3634,10994.138 c 13.0859,137.608 571.7066,65.956 419.8465,1391.199 -195.8079,1122.71 -1027.0363,1808.415 -371.6667,2138.834 -33.035,22.053 20.6583,80.871 0,106.586 -891.1672,-444.12 -0.6177,-1146.297 127.8848,-1740.927 215.8028,-611.102 193.9091,-1629.559 -206.6975,-1695.629 100.9581,-97.572 30.6329,-200.086 30.6329,-200.086 z"><title
                                               id="title9-3">Роҳи шоша</title></path><path
                                             id="Vesica"
                                             class="body_part"
                                             d="m 10346.836,15565.185 c -51.954,-67.511 -15.991,-348.194 -127.884,-508.062 -92.677,-186.176 -710.8021,-96.039 -651.8928,-480.563 84.8524,-415.408 724.0248,-402.391 815.7408,-397.015 591.45,-39.075 752.781,337.625 773.348,387.933 73.871,336.847 -593.509,340.393 -685.43,504.058 -111.894,213.172 23.975,575.321 -123.882,493.626 z"><title
                                               id="title10-1">Масона</title></path><path
                                             id="Renes right"
                                             class="body_part"
                                             d="m 9474.6344,11218.199 c -54.5626,164.466 -54.86,348.103 -238.7716,335.75 -342.5895,108.416 -487.0376,-277.824 -501.5419,-374.824 -14.5042,-97.023 -25.005,-549.219 227.8821,-771.267 253.6878,-222.757 633.1556,-137.882 625.3315,-44.107 137.379,19.422 153.7592,408.567 -75.9301,472.533 79.4304,116.743 64.3313,221.064 -36.97,381.915 z"><title
                                               id="title11-6">Гурда</title></path><path
                                             id="Renes left3"
                                             class="body_part"
                                             d="m 11261.133,11235.38 c 54.242,164.466 54.517,348.08 237.376,335.75 321.794,80.574 484.201,-277.824 498.59,-374.824 14.413,-97 24.868,-549.219 -226.532,-771.267 -252.201,-222.734 -629.449,-137.882 -621.671,-44.108 -136.578,19.423 -152.844,408.591 75.495,472.534 -78.972,116.743 -63.965,221.087 36.765,381.938 z"><title
                                               id="title12-5">Гурда</title></path><path
                                             id="Lien"
                                             class="body_part"
                                             d="m 11986.118,10159.867 c 378.85,178.993 484.315,-391.9362 498.728,-488.9365 14.413,-97.0002 -55.661,-627.0931 -307.061,-849.1643 -252.2,-222.7574 -629.449,-137.9051 -621.671,-44.1305 289.331,378.1181 255.518,995.1223 430.004,1382.2313 z"><title
                                               id="title13-5">Сипурз</title></path></g></g></svg>
                                    </div>
                            </div>
                        </div>
                    </div>                    
                </div>
            </div>
        </div>
    </div>
    
    <?=$footer;?>
    
    
	<div class="loaderContainer">
	    <div class="loaderSection">
	        <img alt="loader" src="../images/loader.gif">
	    </div>
	</div>
</body>
<script type="text/javascript" src="/js/jQuery/jquery-3.5.1.min.js"></script>
<script type="text/javascript" src="/js/index.js?v=<?= time(); ?>"></script>
<script type="text/javascript" src="/js/moderator.js?v=<?= time(); ?>"></script>
<script type="text/javascript" src="/js/jQuery/jquery.scrollTo.js"></script>
<script>
    $("form").on("submit", function (e) {
        e.preventDefault();
    });
    
    $("#disease-photo-input").on("change",function(){
        $(".fill_disease_data_form").submit();  
    });
    
</script>
</html>