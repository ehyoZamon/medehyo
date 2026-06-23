<?php
$mysqli=new mysqli("localhost","ehyozamon_ehyo","!McDuck12070905","ehyozamon_ehyo");


function echo_error($errorContent){
    echo json_encode(array("message"=>"error","error"=>$errorContent));
    exit();
}

if(isset($_REQUEST["type"])){
    if($_REQUEST["type"]=="loadSymptoms"){
        try{
            $query=sprintf("SELECT symptoms_affect FROM diseases WHERE human_part_name LIKE '%s' AND inf_to_%s>0","%" . $_REQUEST["part_name"] . "%",
                                                                                                                        $_REQUEST["user_gender"]);
            
            $res=$mysqli->query($query) or echo_error($mysqli->error);
            
            $symptoms_id=$res->fetch_row()[0];
            while($symptom_id=$res->fetch_row()){
                $symptoms_id=$symptoms_id . "," . $symptom_id[0];
            }
            
            $symptoms_id=explode(",",$symptoms_id);
            $symptoms_id=array_unique($symptoms_id);
            $symptoms_id=implode(",",$symptoms_id);
            
            $query=sprintf("SELECT category,symptom FROM symptoms WHERE id IN (%s) ORDER BY category DESC",$symptoms_id);
            $res=$mysqli->query($query) or echo_error($mysqli->error);
            
            $symptoms = new stdClass();
            while ($symptom = $res->fetch_array()) {
                if (!isset($symptoms->{$symptom[0]})) {
                    $symptoms->{$symptom[0]} = []; // Initialize as empty array
                }
                $symptoms->{$symptom[0]}[] = $symptom[1]; // Add category
                $symptoms->{$symptom[0]}=array_unique($symptoms->{$symptom[0]});
            }
            echo json_encode(array("message"=>"success",
                                    "symptoms"=>$symptoms));
            exit();
        }catch(Exception $e){
            echo json_encode(array("message"=>"error","error"=>$e->getMessage()));
        }
    }else if($_REQUEST["type"]=="loadHabits"){
        try{
            if(!empty($_REQUEST["symptoms"])){
                $symptoms=$_REQUEST["symptoms"];
                $symptoma="'" . $symptoms[0] . "'";
                for($i=1;$i<count($symptoms);$i++){
                    $symptoma=$symptoma . ",'" . $symptoms[$i] . "'";
                }
                
                $query=sprintf("SELECT id FROM symptoms WHERE symptom IN %s", "(" . $symptoma . ")");
                $res=$mysqli->query($query) or echo_error($mysqli->error);
                $habits_affects=[];
                $symptom_nums=[];
                while($symptom=$res->fetch_row()){
                    $symptom=$symptom[0];
                    array_push($symptom_nums,$symptom);
                    $query=sprintf("SELECT habits_affect FROM diseases WHERE FIND_IN_SET('%s',symptoms_affect) > 0 AND human_part_name LIKE '%s' AND inf_to_%s>0 AND NOT habits_affect=''",
                                                                                            $symptom, "%" . $_REQUEST["part_name"] . "%", $_REQUEST["user_gender"]);
                    $result=$mysqli->query($query) or echo_error($mysqli->error);
                    while($habits_affect=$result->fetch_row()){
                        array_push($habits_affects,$habits_affect[0]);
                    }
                } 
                
                
                $habits_affects=implode(",", $habits_affects);
                $habits_affects=explode(",", $habits_affects);
                $habits_affects=array_values(array_unique($habits_affects));
                $habits_affects=implode(",", $habits_affects);
                
                $habits=[];
                if(!empty($habits_affects)){
                    $query=sprintf("SELECT habit FROM habits WHERE id in %s","(" . $habits_affects . ")");
                    $result=$mysqli->query($query) or echo_error($mysqli->error);
                    while($habit=$result->fetch_row()){
                        array_push($habits,$habit[0]);
                    }
                }
                
                $habits=array_values(array_unique($habits));
                
                echo json_encode(array("message"=>"success",
                                        "habits"=>$habits));
                exit();
            }
            echo json_encode(array("message"=>"error"));
        }catch(Exception $e){
            echo json_encode(array("message"=>"error","error"=>$e->getMessage()));
        }
    }else if($_REQUEST["type"]=="loadRiskGroup"){
        try{
            if(!empty($_REQUEST["symptoms"])){
                $symptoms=$_REQUEST["symptoms"];
                $symptoma="'" . $symptoms[0] . "'";
                for($i=1;$i<count($symptoms);$i++){
                    $symptoma=$symptoma . ",'" . $symptoms[$i] . "'";
                }
                
                $query=sprintf("SELECT id FROM symptoms WHERE symptom IN %s", "(" . $symptoma . ")");
                $res=$mysqli->query($query) or echo_error($mysqli->error);
                $risk_group_affects=[];
                $symptom_nums=[];
                while($symptom=$res->fetch_row()){
                    $symptom=$symptom[0];
                    array_push($symptom_nums,$symptom);
                    $query=sprintf("SELECT risk_group_affect FROM diseases WHERE FIND_IN_SET('%s',symptoms_affect) > 0 AND human_part_name LIKE '%s' AND inf_to_%s>0 AND NOT risk_group_affect=''",
                                                                                            $symptom, "%" . $_REQUEST["part_name"] . "%", $_REQUEST["user_gender"]);
                    $result=$mysqli->query($query) or echo_error($mysqli->error);
                    while($risk_group_affect=$result->fetch_row()){
                        array_push($risk_group_affects,$risk_group_affect[0]);
                    }
                }
                
                $risk_group_affects=implode(",", $risk_group_affects);
                $risk_group_affects=explode(",", $risk_group_affects);
                $risk_group_affects=array_values(array_unique($risk_group_affects));
                $risk_group_affects=implode(",", $risk_group_affects);
                
                $risks=[];
                if(!empty($risk_group_affects)){
                    $query=sprintf("SELECT id,question,responses FROM risk_group WHERE id in %s","(" . $risk_group_affects . ")");
                    $result=$mysqli->query($query) or echo_error($mysqli->error);
                    while($risk=$result->fetch_array()){
                        $id=$risk[0];
                        $question=$risk[1];
                        $responses=$risk[2];
                        array_push($risks,$id . "&" . $question . "&" . $responses);
                    }
                }
                
                $risks=array_values(array_unique($risks));
                echo json_encode(array("message"=>"success",
                                       "risks"=>$risks));
                exit();
            }
            echo json_encode(array("message"=>"error"));
            exit();
        }catch(Exception $e){
            echo json_encode(array("message"=>"error","error"=>$e->getMessage()));
            exit();
        }
    }else if($_REQUEST["type"]=="loadDiseasesData"){
        try{
            if(!empty($_REQUEST["symptoms"])){
                if(isset($_REQUEST["habits"])){
                    $js_habits=$_REQUEST["habits"];
                }
                
                $habits=[];
                if(isset($_REQUEST["risk_group"])){
                    $js_risk_groups=$_REQUEST["risk_group"];
                }
                
                $risk_groups=new stdClass();
                $user_weight = $_REQUEST["user_weight"];
                $user_height = $_REQUEST["user_height"];
                $weight_index = $user_weight / (($user_height / 100) ** 2);
                
                $weight_affect_index = 0;
                if ($weight_index < 18.5) {
                  $weight_affect_index = (18.5 - $weight_index) / 2;
                } else if ($weight_index < 24.9) {
                  $weight_affect_index = 0;
                } else {
                  $weight_affect_index = ($weight_index - 24.9) / 2;
                }
                
                if ($weight_affect_index >= 15) { // Use >= to allow 15
                  $weight_affect_index = 15;
                }
                
                if(isset($js_habits)){
                    if(!empty($js_habits)){
                        $js_habits=implode("','",$js_habits);
                        $query=sprintf("SELECT id FROM habits WHERE habit IN %s", "('" . $js_habits . "')");
                        $res=$mysqli->query($query) or echo_error($mysqli->error);
                        
                        while($habit=$res->fetch_row()){
                            $habits[]=$habit[0]; 
                        }
                    }
                }
                
                if(isset($js_risk_groups)){
                    if(!empty($js_risk_groups)){
                        foreach($js_risk_groups as $key=>$risk_group){
                            $risk_group=explode("&",$risk_group);
                            $risk_id="id" . $risk_group[0];
                            $risk_affect=$risk_group[1];
                            $risk_groups->$risk_id=(int) $risk_affect;
                        }
                    }
                }
                
                
                $symptoms=$_REQUEST["symptoms"];
                $symptoma="'" . $symptoms[0] . "'";
                for($i=1;$i<count($symptoms);$i++){
                    $symptoma=$symptoma . ",'" . $symptoms[$i] . "'";
                }
                
                $query=sprintf("SELECT id FROM symptoms WHERE symptom IN %s", "(" . $symptoma . ")");
                $res=$mysqli->query($query) or echo_error($mysqli->error);
                $diseases=[];
                $symptom_nums=[];
                
                while($symptom=$res->fetch_row()){
                    $symptom=$symptom[0];
                    array_push($symptom_nums,$symptom);
                    $query=sprintf("SELECT disease_name FROM diseases WHERE FIND_IN_SET('%s',symptoms_affect) > 0 AND human_part_name LIKE '%s' AND inf_to_%s>0",
                                                                                            $symptom, "%" . $_REQUEST["part_name"] . "%", $_REQUEST["user_gender"]);
                    $result=$mysqli->query($query) or echo_error($mysqli->error);
                    while($disease=$result->fetch_row()){
                        array_push($diseases,$disease[0]);
                    }
                } 
                
                $diseases=array_values(array_unique($diseases));
                $d_names=[];
                $precisions=[];
                $symptoms_details=[];
                $habits_details=[];
                $risk_groups_details=[];
                   
                
                foreach($diseases as $d_name){
                    $query=sprintf("SELECT symptoms_affect FROM diseases WHERE disease_name='%s'",$mysqli->real_escape_string($d_name));
                    $res=$mysqli->query($query) or echo_error($mysqli->error);
                    $d_symptoms=$res->fetch_row()[0];
                    $d_symptoms=explode(",",$d_symptoms);
                    $disease_index=0;
                    $symptom_details=[];
                    
                    foreach($d_symptoms as $symptom){
                        foreach($symptom_nums as $selected_symptom){
                            if($symptom==$selected_symptom){
                                $disease_index+=1;
                                $query=sprintf("SELECT symptom FROM symptoms WHERE id=%d",$mysqli->real_escape_string($selected_symptom));
                                $res=$mysqli->query($query) or echo_error($mysqli->error);
                                $symptom_details[]=$res->fetch_row()[0];
                            }
                        }
                    }
                    
                    $query=sprintf("SELECT inf_to_%s FROM diseases WHERE disease_name='%s'",$_REQUEST["user_gender"],$mysqli->real_escape_string($d_name));
                    $res=$mysqli->query($query) or echo_error($mysqli->error);
                    $gender_affect=$res->fetch_row()[0];
                    
                    $query=sprintf("SELECT age_affect FROM diseases WHERE disease_name='%s'",$mysqli->real_escape_string($d_name));
                    $res=$mysqli->query($query) or echo_error($mysqli->error);
                    $age_affects=$res->fetch_row()[0];
                    $age_affects=explode(",",$age_affects);
                    $age_affect=0;
                    
                    if (count($age_affects) > 0) {
                        foreach ($age_affects as $affect) {
                            if (strlen($affect) > 1) {
                                $affect = explode("&", $affect);
                                if (isset($_REQUEST["user_age"]) && 
                                    $_REQUEST["user_age"] >= $affect[0] && 
                                    $_REQUEST["user_age"] <= $affect[1]) 
                                {
                                    $age_affect = $affect[2];
                                    break;
                                }
                            }
                        }
                    }
                    
                    $habits_affect=0;
                    $habit_details=[];
                    
                    if(!empty($habits)){
                        $query=sprintf("SELECT habits_affect FROM diseases WHERE disease_name='%s'",$mysqli->real_escape_string($d_name));
                        $res=$mysqli->query($query) or echo_error($mysqli->error);
                        $d_habits_affect=$res->fetch_row()[0];
                        $d_habits_affect=explode(",",$d_habits_affect);
    
                        if(!empty($d_habits_affect)){
                            $similar_habits=array_intersect($d_habits_affect,$habits);
                            if(!empty($similar_habits)){
                                $query=sprintf("SELECT SUM(value) FROM habits WHERE id IN %s", "(" . implode(",",$similar_habits) . ")");
                                $result=$mysqli->query($query) or echo_error($mysqli->error);
                                $habits_affect=(float) $result->fetch_row()[0];
                                
                                $query=sprintf("SELECT habit FROM habits WHERE id IN %s", "(" . implode(",",$similar_habits) . ")");
                                $res=$mysqli->query($query) or echo_error($mysqli->error);
                                while ($habit_detail = $res->fetch_row()) {
                                    $habit_details[] = $habit_detail[0];
                                }

                            }
                        }
                    }
                    
                    
                    $risk_groups_affect=0;
                    $risk_group_details=[];
                    
                    if(count((array) $risk_groups)>0){
                        $query=sprintf("SELECT risk_group_affect FROM diseases WHERE disease_name='%s' AND NOT risk_group_affect=''",$mysqli->real_escape_string($d_name));
                        $res=$mysqli->query($query) or echo_error($mysqli->error);
                        $d_risk_group_affect=$res->fetch_row()[0];
                        $d_risk_group_affect=explode(",",$d_risk_group_affect);
                        if(!empty($d_risk_group_affect)){
                            foreach($d_risk_group_affect as $key=>$risk_id){
                                $risk="id" . $risk_id;
                                if(isset($risk_groups->$risk)){
                                    $risk_groups_affect=$risk_groups_affect+$risk_groups->$risk;
                                    $query=sprintf("SELECT short_description FROM risk_group WHERE id=%d AND NOT short_description=''",$risk_id);
                                    $res=$mysqli->query($query) or echo_error($mysqli->error);
                                    $result=$res->fetch_row();
                                    if(isset($result)){
                                        $risk_group_details[]=$result[0];
                                    }
                                }
                            }
                        }
                    }
                    
                    
                    $weight_affect=0;
                    if($weight_affect_index>0){
                        $query=sprintf("SELECT weight_affect FROM diseases WHERE disease_name='%s'",$mysqli->real_escape_string($d_name));
                        $res=$mysqli->query($query) or echo_error($mysqli->error);
                        $weight_num=$res->fetch_row()[0];
                        if($weight_num!=0){
                            if($weight_num==1){
                                if($weight_index<18.5){
                                    $weight_affect=$weight_affect_index;
                                }
                            }else if($weight_num==2){
                                if($weight_index>24.9){
                                    $weight_affect=$weight_affect_index;
                                }
                            }else{
                                $weight_affect=$weight_affect_index;
                            }
                        }
                    }
                    
                    $precision=round(50*$disease_index/count($d_symptoms),1); //affect of symptoms
                    $precision=$precision+$gender_affect/100*6; //affect of gender
                    $precision=$precision+$age_affect/100*6; //affect of age
                    $precision=$precision+$habits_affect; //affect of habits
                    $precision=$precision+$risk_groups_affect; //affect of risk_group
                    $precision=$precision+$weight_affect; //affect of weight
                    $precision=round($precision,3);
                    
                    if($precision>75){
                        $precision=75;
                    }
                    
                    array_push($d_names,$d_name);
                    array_push($precisions,$precision);
                    array_push($symptoms_details,$symptom_details);
                    array_push($habits_details,$habit_details);
                    array_push($risk_groups_details,$risk_group_details);
                } 
                    
                    
            
                for ($i = 0; $i < count($precisions) - 1; $i++) {
                    for ($j = $i + 1; $j < count($precisions); $j++) {
                         if ($precisions[$i] < $precisions[$j]) {
                            $temp = $precisions[$i];
                            $precisions[$i] = $precisions[$j];
                            $precisions[$j] = $temp;
                            $temp=$d_names[$i];
                            $d_names[$i]=$d_names[$j];
                            $d_names[$j]=$temp;
                            $temp=$symptoms_details[$i];
                            $symptoms_details[$i]=$symptoms_details[$j];
                            $symptoms_details[$j]=$temp;
                            $temp=$habits_details[$i];
                            $habits_details[$i]=$habits_details[$j];
                            $habits_details[$j]=$temp;
                            $temp=$risk_groups_details[$i];
                            $risk_groups_details[$i]=$risk_groups_details[$j];
                            $risk_groups_details[$j]=$temp;
                         }
                    }
                } 
                 
                echo json_encode(array("message"=>"success",
                                        "diseases"=>$d_names,
                                        "precisions"=>$precisions,
                                        "symptom_details"=>$symptoms_details,
                                        "habit_details"=>$habits_details,
                                        "risk_group_details"=>$risk_groups_details));
                exit();
            }
            echo json_encode(array("message"=>"error"));
            exit();
        }catch(Exception $e){
            echo json_encode(array("message"=>"error","error"=>$e->getMessage()));
            exit();
        }    
    }
}

?>