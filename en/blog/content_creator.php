<?php

$mysqli=new mysqli("localhost","ehyozamon_ehyo","!McDuck12070905","ehyozamon_ehyo");
$symbols = array(
    "а" => "a",
    "б" => "b",
    "в" => "v",
    "г" => "g",
    "д" => "d",
    "е" => "e",
    "ё" => "yo",
    "ж" => "zh",
    "з" => "z",
    "и" => "i",
    "й" => "y",
    "к" => "k",
    "л" => "l",
    "м" => "m",
    "н" => "n",
    "о" => "o",
    "п" => "p",
    "р" => "r",
    "с" => "s",
    "т" => "t",
    "у" => "u",
    "ф" => "f",
    "х" => "kh",
    "ц" => "ts",
    "ч" => "ch",
    "ш" => "sh",
    "щ" => "shch",
    "ъ" => "",
    "ы" => "y",
    "ь" => "",
    "э" => "e",
    "ю" => "yu",
    "я" => "ya",
    "ғ" => "gh",
    "қ" => "q",
    "ӣ" => "i",
    "ҷ" => "j",
    "А" => "a",
    "Б" => "b",
    "В" => "v",
    "Г" => "g",
    "Д" => "d",
    "Е" => "e",
    "Ё" => "yo",
    "Ж" => "zh",
    "З" => "z",
    "И" => "i",
    "Й" => "y",
    "К" => "k",
    "Л" => "l",
    "М" => "m",
    "Н" => "n",
    "О" => "o",
    "П" => "p",
    "Р" => "r",
    "С" => "s",
    "Т" => "t",
    "У" => "u",
    "Ф" => "f",
    "Х" => "kh",
    "Ц" => "ts",
    "Ч" => "ch",
    "Ш" => "sh",
    "Щ" => "shch",
    "Ъ" => "",
    "Ы" => "y",
    "Ь" => "",
    "Э" => "e",
    "Ю" => "yu",
    "Я" => "ya",
    "Ғ" => "gh",
    "Қ" => "q",
    "Ӣ" => "i",
    "Ҷ" => "j",
    " "=>"_"
);

function loadSymptoms($disease_id) {
    global $mysqli; // Assuming $mysqli is your database connection

    // Prepared statement for security
    $stmt = $mysqli->prepare("SELECT symptoms_affect FROM diseases WHERE id = ?");
    $stmt->bind_param("i", $disease_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) { 
        return "No symptoms found"; // Handle case where no disease is found
    }

    $symptoms_id = $result->fetch_row()[0]; 

    // Check if symptoms_affect needs processing
    if (strpos($symptoms_id, ',') === false) {
        // Single symptom case
        $symptoms = [$symptoms_id];
    } else {
       $symptoms = explode(",", $symptoms_id);
    }

    $placeholders = str_repeat('?,', count($symptoms) - 1) . '?';
    $query = sprintf("SELECT symptom FROM symptoms WHERE id IN (%s) ORDER BY category DESC", $placeholders);
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param(str_repeat("i", count($symptoms)), ...$symptoms); // Bind parameters safely
    $stmt->execute();
    $result = $stmt->get_result();

    $output_symptoms = [];
    while ($row = $result->fetch_row()) {
        if(mb_strlen($row[0])>2){
            $output_symptoms[] = $row[0];
        }
    }
    return implode(";</li><li>", $output_symptoms);
}

function loadHabits($disease_id) {
    global $mysqli; // Assuming $mysqli is your database connection
    // Prepared statement for security
    $stmt = $mysqli->prepare("SELECT habits_affect FROM diseases WHERE id = ?");
    $stmt->bind_param("i", $disease_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) { 
        return "No habits found"; // Handle case where no disease is found
    }

    $habits_id = $result->fetch_row()[0]; 

    // Check if habitss_affect needs processing
    if (strpos($habits_id, ',') === false) {
        // Single habit case
        $habits = [$habits_id];
    } else {
       $habits = explode(",", $habits_id);
    }
    
    $placeholders = str_repeat('?,', count($habits) - 1) . '?';
    $query = sprintf("SELECT habit FROM habits WHERE id IN (%s) ORDER BY habit DESC", $placeholders);
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param(str_repeat("i", count($habits)), ...$habits); // Bind parameters safely
    $stmt->execute();
    $result = $stmt->get_result();
    
    $output_habits = [];
    while ($row = $result->fetch_row()) {
        if(mb_strlen($row[0])>2){
            $output_habits[] = $row[0];
        }
    }
    
    return implode(";</li><li>", $output_habits);
}

function loadRiskGroup($disease_id) {
    global $mysqli; // Assuming $mysqli is your database connection
    
    // Prepared statement for security
    $stmt = $mysqli->prepare("SELECT risk_group_affect FROM diseases WHERE id = ?");
    $stmt->bind_param("i", $disease_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) { 
        return "No risks found"; // Handle case where no disease is found
    }

    $risks_id = $result->fetch_row()[0]; 

    // Check if risks_affect needs processing
    if (strpos($risks_id, ',') === false) {
        // Single risk case
        $risks = [$risks_id];
    } else {
       $risks = explode(",", $risks_id);
    }
    
    $placeholders = str_repeat('?,', count($risks) - 1) . '?';
    $query = sprintf("SELECT short_description FROM risk_group WHERE id IN (%s) ORDER BY short_description DESC", $placeholders);
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param(str_repeat("i", count($risks)), ...$risks); // Bind parameters safely
    $stmt->execute();
    $result = $stmt->get_result();
    
    $output_risks = [];
    while ($row = $result->fetch_row()) {
        if(mb_strlen($row[0])>2){
            $output_risks[] = $row[0];
        }
    }
    
    return implode(";</li><li>", $output_risks);
}

$query = "SELECT id, disease_name FROM diseases";

// Execute the query safely (assuming prepared statements are supported)
if ($stmt = $mysqli->prepare($query)) { 
    $stmt->execute();
    $diseases = $stmt->get_result();

    while ($disease = $diseases->fetch_assoc()) { 
        $d_id = $disease['id']; 
        $disease_name = $disease['disease_name']; 
        $head_meta="\$head_meta";
        $header="\$header";
        $footer="\$footer";
        $sim_articles="\$sim_articles";

        // Convert the string based on your symbols mapping
       
        echo $d_id;
        echo $disease_name;
        
        echo "ok1";
        $disease_symptoms="<li>" . loadSymptoms($d_id) . ".</li>";
        echo "ok2";
        $disease_habits="<li>" . loadHabits($d_id) . ".</li>";
        echo "ok3";
        $disease_risks="<li>" . loadRiskGroup($d_id) . ".</li>";
        
$content=<<<EOT
<?php
require_once "../base.php";
?>
<!DOCTYPE html>
<html lang="tg">
<head>
    <title>$disease_name</title>
    <?=$head_meta;?>
	<meta name="keywords" content="$disease_name, аломатҳои $disease_name, одатҳои ба $disease_name таъсиркунанда, омилҳои хавфи $disease_name, беморӣ, нишонаҳо, аломатҳо, одатҳо, омилҳои хавф, гурӯҳи хафв"/>
    <meta name="description" content="$disease_name: аломатҳо хос, одатҳо ва омилҳои хафви беморӣ">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="og:title" content="$disease_name">
    <meta property="og:description" content="$disease_name: аломатҳои хос, одатҳо ва омилҳои хафви беморӣ"/>
    <link rel="stylesheet" href="/css/article-main.css?v<?= time(); ?>"/>
</head>

<body>
    <?=$header;?>
    
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href=/en/>Ehyo</a></li>
                    <li>Нашрҳо</li>
                </ul>
            </nav>
            
            <div class="article_container">
                <div class="article">
                    <h1>Аломатҳо, одатҳо ва омилҳои хафви $disease_name</h1>
                    <div class="reviewed_by">
                        <div class="author_profile">
                            <img alt="author" class="author_image" src="/images/profiles/mirzobakhtiyor-rahmatov.png"/>
                        </div>
                        <div class="review_info">
                            <p>
                                <span class="review_text">Тафтиш шудааст аз тарафи <span class="article_reviewer">Ehyo</span>,<time datetime=""></time></span>
                                <span>Муаллиф: <span class="article_author">Мирзобахтиёр Раҳматов</span></span>  
                            </p>
                        </div>
                    </div>
                    
                    <div class="inner_navigation">
                        <nav>
                            <ul>
                                <li><a href="#symptoms">аломатҳои хос</a></li>
                                <li><a href="#habits">одатҳои таъсиркунанда</a></li>
                                <li><a href="#risk_group">омилҳои хавф</a></li>
                            </ul>
                        </nav>
                    </div>
                    
                    <div class="article_content">
                        <div>
                            <p><b>Матни дар поён овардашуда хусусияти маълумотӣ дорад ва тавсияи духтуронро рад намекунад. Агар аломатҳои беморӣ дошта бошед, лутфан ба духтури худ муроҷиат кунед!</b></p>
                        </div> 
                        
                        <div id="symptoms" class="article_block">
                            <h2>Аломатҳо</h2>
                            <p>Аломатҳое, ки ба беморӣ хосанд:</p>
                            <ul>
                                $disease_symptoms
                            </ul>
                        </div>
                        
                        
                        <div id="habits" class="article_block">
                            <h2>Одатҳо ва тарзи ҳаёт</h2>
                            <p>Одатҳо ва тарзи ҳаёти ба беморӣ таъсиррасонанда:</p>
                            <ul>          
                                $disease_habits
                            </ul>
                        </div>
                        
                        <div id="risk_group" class="article_block">
                            <h2>Омилҳои хавфи беморӣ</h2>
                            <p>Омилҳо ё гурӯҳи хавфи беморӣ:</p>
                            <ul>          
                                $disease_risks                            
                            </ul>
                        </div>
                        
                        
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
EOT;
         $disease_name = strtr($disease_name, $symbols); 
        $new_publication=fopen($disease_name . ".php","wx");
        fwrite($new_publication,$content);
        fclose($new_publication);
    }
} else {
    die("Error preparing query: " . $mysqli->error); 
}


?>