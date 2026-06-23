<?php
function replaceText($dir, $oldText, $newText) {
    if (!is_dir($dir)) {
        die("Invalid directory: $dir");
    }

    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file == '.' || $file == '..') {
            continue;
        }
        
        if ($file=="replace.php") {
            continue;
            echo "_________________________________________________________";
        }
        
        $filePath = $dir . "/". $file;
        $filePath=str_replace("//","/",$filePath);
        echo $filePath . "<br>";
        if (is_file($filePath)) {
            $content = file_get_contents($filePath);
            $newContent = str_replace($oldText, $newText, $content);
            $newFile = fopen($filePath, "w");
            fwrite($newFile, $newContent);
            fclose($newFile);
            echo "__________________________________________________________";
        } else if (is_dir($filePath)) {
            replaceText($filePath, $oldText, $newText);
        }
    }
}

$dir = '../en/';
$oldText = '/en/en/';
$newText = '/en/';

replaceText($dir, $oldText, $newText);
echo "Text replacement completed successfully";
?>