<?php
require_once "../tj/base.php";
?>
<!DOCTYPE html>
<html lang="tg">
<head>
<title>Keyword generator</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,7,9,10,chrome=1"> 
	<meta name="keywords" content="keyword generator,keywords, keyword, generator"/>
    <meta name="description" content="Keyword generator">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov">
    <meta name="robots" content="index, follow">
    
    <meta name="copyright" content="© 2024 Ehyo">
    <meta name="og:title" content="Keyword generator">
    <meta property="og:description" content="Keyword generator"/>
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
    <link rel="stylesheet" href="/css/error-page.css?v<?= time(); ?>"/>
</head>
<body>

    <?=$header;?>
    
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href="/">Ehyo</a></li>
                    <li>Keyword generator</li>
                </ul>
            </nav>
            
            <div class="error_container">
                <h2>Generate keywords from the given content</h2>
                <div class="error_info">
                    <textarea id="content_to_make_keywords" style="width: 100%; height: 350px;">
                    </textarea><br>
                    <input type="submit" value="Generate" id="generate" style="background-color: rgb(39,68,86); color: rgb(247,247,247); cursor: pointer; border: 0; margin: 0;padding: 10px; widht: 100%;">
                </div>
                <p id="generated_keywords">
                </p>
            </div>
        </div>
    </div>
    
    <?=$footer;?>
</body>
<script type="text/javascript" src="/js/jQuery/jquery-3.5.1.min.js"></script>
<script type="text/javascript" src="/js/index.js?v=<?= time(); ?>"></script>
<script>
function findMostUsedKeyword(text) {
  // Split the text into words
  const words = text.toLowerCase().split(' ');

  // Create an object to store the frequency of each word
  const wordFrequencies = {};

  // Iterate through each word and increment its frequency
  for (const word of words) {
    if (word === '') continue; // Ignore empty words

    if (wordFrequencies[word]) {
      wordFrequencies[word]++;
    } else {
      wordFrequencies[word] = 1;
    }
  }

  // Find the word with the highest frequency
  let mostUsedKeyword = '';
  let highestFrequency = 0;

  for (const [keyword, frequency] of Object.entries(wordFrequencies)) {
    if (frequency > highestFrequency) {
      mostUsedKeyword = keyword;
      highestFrequency = frequency;
    }
  }

  return mostUsedKeyword;
}

$("#generate").on("click",function(){
    var content=$("#content_to_make_keywords").val();
    var keywords;
    content=content.replaceAll(","," ");
    content=content.replaceAll(";"," ");
    content=content.trim();
    $("#content_to_make_keywords").val(content);
    var special_keywords=[" ба ", " дар ", " ва ", " ки ", " аз ", " аст", " мебошад", " кардан", " як ", " шудани", " то ", " ё ", " бо ", " он ", " ин "," мекунад"];
    special_keywords.forEach(keyword => {
        content=content.replaceAll(keyword," ");
        content=content.trim();
    });
    var keyword;
    var i=0;
    var j=0;
    while(i<10){
        keyword=findMostUsedKeyword(content);
        console.log(keyword);
        content=content.replaceAll(" "+keyword+" "," ");
        content=content.trim();
        $("#content_to_make_keywords").val(content);
        j++;
        if(keyword.length<3 && j<100){
            continue;
        }
        keywords=keywords+keyword+",";
        i++;
    }
    $("#generated_keywords").html(keywords);
});
</script>
</html>