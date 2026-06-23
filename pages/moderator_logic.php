<?php
$mysqli=new mysqli("localhost","ehyozamon_ehyo","!McDuck12070905","ehyozamon_ehyo");


if(isset($_REQUEST["type"])){
    try{
        if($_REQUEST["type"]=="symptom_autofillment"){
            $query=sprintf("SELECT symptom FROM symptoms WHERE symptom LIKE '%s' LIMIT 10;",'%' . $_REQUEST["symptom_input"] . '%');
            $res=$mysqli->query($query) or die($mysqli->error);
            $symptoms=[];
            while($symptom=$res->fetch_row()){
                array_push($symptoms,$symptom[0]);
            }
            $symptoms=array_unique($symptoms);
            
            echo json_encode(array("symptoms"=>$symptoms,
                                    "message"=>"success"));
            exit();
        }else if($_REQUEST["type"]=="add_images"){
            if(isset($_FILES["condition_photos"])){
                if($_FILES["condition_photos"]["size"]!=0){
                    
                    // Извлечение загруженного файла
                    $image = $_FILES['condition_photos']['tmp_name'];
                    
                    // Новый размер для изображения
                    $width = 300;
                    
                    // Определение типа изображения
                    $image_type = exif_imagetype($image);
                    
                    // Генерация нового изображения на основе заданного типа $image_type
                    switch ($image_type) {
                        case IMAGETYPE_JPEG:
                            $new_image = imagecreatefromjpeg($image);
                            break;
                        case IMAGETYPE_PNG:
                            $new_image = imagecreatefrompng($image);
                            break;
                        case IMAGETYPE_GIF:
                            $new_image = imagecreatefromgif($image);
                            break;
                    }
                    
                    // Изменение размера изображения
                    $new_image = imagescale($new_image, $width);
                    
                    $directory = '../images/disease_photos/';
                    
                    switch ($image_type) {
                        case IMAGETYPE_JPEG:
                            $new_filename ='condition-' . time() . '.jpg';
                            imagejpeg($new_image, $directory . $new_filename);
                            break;
                        case IMAGETYPE_PNG:
                            $new_filename ='condition-' . time() . '.png';
                            imagepng($new_image, $directory . $new_filename);
                            break;
                        case IMAGETYPE_GIF:
                            $new_filename ='condition-' . time() . '.gif';
                            imagegif($new_image, $directory . $new_filename);
                            break;
                    }
                    
                    imagedestroy($new_image);
                    $condition_photo=$new_filename;
                    /*$query=sprintf("UPDATE users SET avatar='%s' WHERE email='%s'",
                                            $mysqli->real_escape_string($avatar),
                                            $_SESSION["user_email"]);
                    $mysqli->query($query) or die($mysqli->error);*/
                    echo json_encode(array("message"=>"success","condition_photo"=>$condition_photo));
                    exit();
                } 
                
                echo json_encode(array("message"=>"nothing_changed"));
                exit();
            }
        }else if($_REQUEST["type"]=="publicate_disease"){
            $symptoms=explode(",",$_REQUEST["symptoms"]);
            $habits=explode(",",$_REQUEST["habit_affects"]);
            $body_parts=$_REQUEST["body_parts"];
            $disease_name=$_REQUEST["disease_info_name"];
            $risk_group_affects=explode(",",$_REQUEST["risk_group_affects"]);
            $weight_affect=$_REQUEST["weight_affect"];
            $condition_photos=$_REQUEST["condition_photos"];
            
            foreach($symptoms as $key=>$symptom){
                $query=sprintf("SELECT COUNT(symptom) FROM symptoms WHERE symptom='%s'",$mysqli->real_escape_string($symptom));
                $res=$mysqli->query($query) or die($mysqli->error);
                $response=$res->fetch_row();
                if($response[0]==0){
                    $query=sprintf("INSERT INTO symptoms(symptom) values('%s')",$mysqli->real_escape_string($symptom));
                    $mysqli->query($query) or die($mysqli->error);
                }
            }
            
            foreach($habits as $key=>$habit_value){
                $habit_val=explode("&",$habit_value);
                $habit=$habit_val[0];
                $habit_affect=$habit_val[1];
                $query=sprintf("SELECT COUNT(habit) FROM habits WHERE habit='%s' AND value=%f",
                                                        $mysqli->real_escape_string($habit),
                                                        $habit_affect);
                $res=$mysqli->query($query) or die($mysqli->error);
                $response=$res->fetch_row();
                
                if($response[0]==0){
                    $query=sprintf("INSERT INTO habits(habit,value) values('%s',%f)",
                                                        $mysqli->real_escape_string($habit),
                                                        $habit_affect);
                    $mysqli->query($query) or die($mysqli->error);
                }
            }
            
            foreach($risk_group_affects as $key=>$risk_value){
                $risk_val=explode("&",$risk_value);
                $risk_question=$risk_val[0];
                $risk_data=$risk_val[1];
                $query=sprintf("SELECT COUNT(id) FROM risk_group WHERE question='%s' AND responses='%s'",
                                                        $mysqli->real_escape_string($risk_question),
                                                        $mysqli->real_escape_string($risk_data));
                
                $res=$mysqli->query($query) or die($mysqli->error);
                $response=$res->fetch_row();
                
                if($response[0]==0){ 
                    $query=sprintf("INSERT INTO risk_group(question,responses) VALUES('%s','%s')",
                                                        $mysqli->real_escape_string($risk_question), 
                                                        $mysqli->real_escape_string($risk_data));
                    $mysqli->query($query) or die($mysqli->error);
                }
            }
            
            
            
            $symptoms=$_REQUEST["symptoms"];
            $symptoms=str_replace(",","','",$symptoms);
            $symptoms="'" . $symptoms . "'";
            $query = sprintf("SELECT id FROM symptoms WHERE symptom IN (%s)", $symptoms);
            $res = $mysqli->query($query) or die($mysqli->error);
            
            $symptom_ids = [];
            
            while ($response = $res->fetch_row()) {
                $symptom_ids[] = $response[0];
            }
            
            $symptoms = implode(",", $symptom_ids);
            
            $habits=explode(",",$_REQUEST["habit_affects"]);
            $habit_ids=[];
            foreach($habits as $key=>$habit_value){
                $habit_val=explode("&",$habit_value);
                $habit=$habit_val[0];
                $habit_affect=$habit_val[1]; 
                $query=sprintf("SELECT id FROM habits WHERE habit='%s' AND value=%f AND NOT habit=''",
                                                        $mysqli->real_escape_string($habit),
                                                        $habit_affect);
                $res=$mysqli->query($query) or die($mysqli->error);
                $habit_ids[]=$res->fetch_row()[0];
            }
            
            $habits=implode(",",$habit_ids);
            
            $risk_group_affects=explode(",",$_REQUEST["risk_group_affects"]);
            $risk_group_affect_ids=[];
            foreach($risk_group_affects as $key=>$risk_group_value){
                $risk_group_val=explode("&",$risk_group_value);
                $risk_question=$risk_group_val[0];
                $risk_data=$risk_group_val[1];
                
                $query=sprintf("SELECT id FROM risk_group WHERE question='%s' AND responses='%s'",
                                                        $mysqli->real_escape_string($risk_question),
                                                        $mysqli->real_escape_string($risk_data));
                $res=$mysqli->query($query) or die($mysqli->error);
                $risk_group_affect_ids[]=$res->fetch_row()[0];
            }
            
            if(!empty($risk_group_affect_ids)){
                $risk_group_affects=implode(",",$risk_group_affect_ids);
            }
            
            $query=sprintf("SELECT COUNT(ID) FROM diseases WHERE disease_name='%s'",$disease_name);
            $res=$mysqli->query($query);
            if($res->fetch_row()[0]>0){
                $query=sprintf("UPDATE diseases SET human_part_name='%s',
                                                    symptoms_affect='%s',
                                                    inf_to_male=%d,
                                                    inf_to_female=%d,
                                                    age_affect='%s',
                                                    habits_affect='%s',
                                                    risk_group_affect='%s',
                                                    weight_affect=%d,
                                                    condition_photos='%s',
                                                    last_update=CURRENT_TIMESTAMP WHERE disease_name='%s'",
                                                    $mysqli->real_escape_string($body_parts),
                                                    $mysqli->real_escape_string($symptoms),
                                                    $mysqli->real_escape_string($_REQUEST["inf_to_male"]),
                                                    $mysqli->real_escape_string($_REQUEST["inf_to_female"]),
                                                    $mysqli->real_escape_string($_REQUEST["age_affects"]),
                                                    $mysqli->real_escape_string($habits),
                                                    $mysqli->real_escape_string($risk_group_affects),
                                                    $mysqli->real_escape_string($weight_affect),
                                                    $mysqli->real_escape_string($condition_photos),
                                                    $mysqli->real_escape_string($disease_name));
            }else{
                $query = sprintf("INSERT INTO diseases(disease_name,human_part_name,symptoms_affect,inf_to_male,inf_to_female,age_affect,habits_affect,risk_group_affect,weight_affect,condition_photos) VALUES(
                    '%s',
                    '%s',
                    '%s',
                    %d,
                    %d,
                    '%s',
                    '%s',
                    '%s',
                    %d,
                    '%s')",
                    $mysqli->real_escape_string($disease_name),
                    $mysqli->real_escape_string($body_parts),
                    $mysqli->real_escape_string($symptoms),
                    $mysqli->real_escape_string($_REQUEST["inf_to_male"]),
                    $mysqli->real_escape_string($_REQUEST["inf_to_female"]),
                    $mysqli->real_escape_string($_REQUEST["age_affects"]),
                    $mysqli->real_escape_string($habits),
                    $mysqli->real_escape_string($risk_group_affects),
                    $mysqli->real_escape_string($weight_affect),
                    $mysqli->real_escape_string($condition_photos)
                );
            }
            
            $mysqli->query($query) or die($mysqli->error);
            echo json_encode(array("message"=>"success"));
            exit();
        }else if($_REQUEST["type"]=="disease_name_autofillment"){
            $query=sprintf("SELECT disease_name FROM diseases WHERE disease_name LIKE '%s' LIMIT 10;", '%' . $_REQUEST["disease_name_input"] . '%');
            $res=$mysqli->query($query) or die($mysqli->error);
            $diseases=[];
            
            while($disease=$res->fetch_row()){
                array_push($diseases,$disease[0]);
            }
            
            
            $diseases=array_unique($diseases);
            
            echo json_encode(array("diseases"=>$diseases,
                                    "message"=>"success"));
            exit();
        }else if($_REQUEST["type"]=="habit_autofillment"){
            $query=sprintf("SELECT habit,value FROM habits WHERE habit LIKE '%s' LIMIT 10;", '%' . $_REQUEST["habit_input"] . '%');
            $res=$mysqli->query($query) or die($mysqli->error);
            $habits=[];
            
            while($habit=$res->fetch_array()){
                $habits[]=$habit[0] . "-" . $habit[1];
            }
            
            $habits=array_unique($habits);
            
            echo json_encode(array("habits"=>$habits,
                                    "message"=>"success"));
            exit();
        }else if($_REQUEST["type"]=="risk_group_autofillment"){
            $query=sprintf("SELECT question,responses FROM risk_group WHERE question LIKE '%s' LIMIT 10;", "%" . $_REQUEST["question_input"] . "%");
            $res=$mysqli->query($query) or die($mysqli->error);
            $risk_groups=[];
            
            while($risk=$res->fetch_array()){
                $risk_groups[]=$risk[0] . ":" . $risk[1];
            } 
            
            $risk_groups=array_unique($risk_groups);
            
            echo json_encode(array("risk_groups"=>$risk_groups,
                                    "message"=>"success"));
            exit();
        }else if($_REQUEST["type"]=="disease_data_autofillment"){
            $query=sprintf("SELECT id,human_part_name,inf_to_male,inf_to_female,age_affect,weight_affect,condition_photos FROM diseases WHERE disease_name='%s'",$mysqli->real_escape_string($_REQUEST["disease_name"]));
            $res=$mysqli->query($query) or die($mysqli->error);
            $res=$res->fetch_array();
            $disease_id=$res["id"];
            $inf_to_male=$res["inf_to_male"];
            $inf_to_female=$res["inf_to_female"];
            $age_affect=explode(",",$res["age_affect"]);
            $weight_affect=$res["weight_affect"];
            $condition_photos=[];
            if(isset($res["condition_photos"])){
                $condition_photos=explode(",",$res["condition_photos"]);
            }
            
            //loading parts
            $disease_parts=explode(",",$res["human_part_name"]);
            
            //loading disease symptoms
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
            
            //loading disease affecting habits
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
            $query = sprintf("SELECT habit,value FROM habits WHERE id IN (%s) ORDER BY habit DESC", $placeholders);
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param(str_repeat("i", count($habits)), ...$habits); // Bind parameters safely
            $stmt->execute();
            $result = $stmt->get_result();
            
            $output_habits = [];
            while ($row = $result->fetch_array()) {
                if(mb_strlen($row["habit"])>2){
                    $output_habits[] = [$row["habit"],$row["value"]];
                }
            }
            
            //loading risk group questions of disease
            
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
            $query = sprintf("SELECT question,responses FROM risk_group WHERE id IN (%s) ORDER BY short_description DESC", $placeholders);
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param(str_repeat("i", count($risks)), ...$risks); // Bind parameters safely
            $stmt->execute();
            $result = $stmt->get_result();
            
            $output_risks = [];
            while ($row = $result->fetch_array()) {
                if(mb_strlen($row["question"])>2){
                    $output_risks[] = [$row["question"],$row["responses"]];
                }
            }
            
            
            
            echo json_encode(array("message"=>"success",
                                "disease_parts"=>$disease_parts,
                                "disease_symptoms"=>$output_symptoms,
                                "inf_to_male"=>$inf_to_male,
                                "inf_to_female"=>$inf_to_female,
                                "age_affect"=>$age_affect,
                                "disease_affecting_habits"=>$output_habits,
                                "disease_risk_group"=>$output_risks,
                                "weight_affect"=>$weight_affect,
                                "condition_photos"=>$condition_photos));
            exit();
        }
    }catch(Exception $e){
        echo json_encode(array("message"=>"error","error"=>$e->getMessage()));
        exit();
    }
}
?>