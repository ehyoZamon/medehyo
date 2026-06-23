<?php
require_once "../base.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Search for Diseases, Treatments and Prevention</title>
    <?=$head_meta;?>
    <meta name="keywords" content="disease search, search, illness, treatment, prevention, treatment methods, diseases, sickness, pain, therapy, disease prevention, disease treatment"/>
    <meta name="description" content="Disease search: search by name, search by symptoms, filtering and sorting of diseases">  
    <meta name="author" content="Mirzobakhtiyor Rahmatov"/>
    <meta name="og:title" content="Search for Diseases, Treatments and Prevention"/>
    <meta property="og:description" content="Disease search: search by name, search by symptoms, filtering and sorting of diseases"/>
    <meta property="article:author" content="Mirzobakhtiyor Rahmatov" /> 
	
    <link rel="stylesheet" href="/css/conditions.css?v<?= time(); ?>"/>
    
</head>
<body>
    <?=$header;?>
    
    <div class="main">
        <div class="main_container">
            <nav class="breadcrumbs">
                <ul>
                    <li><a href=/en/>Ehyo</a></li>
                    <li>Diseases</li>
                </ul>
            </nav>
            
            <div class="conditions_container">
                <h1>Diseases and Search</h1>
                <div class="gcse-search" style="border-radius: 5px;padding: 0px;"></div>
                <div class="categories">
                    <div class="category_group"> 
                        <h3>A</h3>
                        <ul>
                            <li><a href="/en/blog/acne.php">Acne</a></li>
                            <li><a href="/en/blog/angina.php">Angina</a></li>
                            <li><a href="/en/blog/artriti_revmatoidi.php">Rheumatoid Arthritis</a></li>
                            <li><a href="/en/blog/astigmatizm.php">Astigmatism</a></li>
                            <li><a href="/en/blog/bemorii_altsgeymer.php">Alzheimer's</a></li>
                            <li><a href="/en/blog/arrhythmia.php">Arrhythmia</a></li>
                            <li><a href="/en/blog/bronch-astma.php">Bronchial Asthma</a></li> 
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>B</h3>
                        <ul>
                            <li><a href="/en/blog/bemorii_parkinson.php">Parkinson's Disease</a></li>
                            <li><a href="/en/blog/bemorii_sil_(tuberkulyoz).php">Tuberculosis</a></li>
                            <li><a href="/en/blog/bradikardiya.php">Bradycardia</a></li>
                            <li><a href="/en/blog/bronkhit.php">Bronchitis</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>B</h3>
                        <ul>
                            <li><a href="/en/blog/varami_maghzi_sar_(opukhol).php">Brain Tumor</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>G</h3>
                        <ul>
                            <li><a href="/en/blog/glaukoma.php">Glaucoma</a></li>
                            <li><a href="/en/blog/gaymorit.php">Sinusitis</a></li>
                            <li><a href="/en/blog/gastrit.php">Gastritis</a></li>
                            <li><a href="/en/blog/gepatit_B.php">Hepatitis B</a></li>
                            <li><a href="/en/blog/gepatit_s.php">Hepatitis C</a></li>
                            <li><a href="/en/blog/gipertireoz.php">Hyperthyroidism</a></li>
                            <li><a href="/en/blog/gipotireoz.php">Hypothyroidism</a></li>
                            <li><a href="/en/blog/gripp.php">Influenza</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>D</h3>
                        <ul>
                            <li><a href="/en/blog/dejavu-feel-of-familiarity.php">Déjà vu</a></li>
                            <li><a href="/en/blog/dakriosistit.php">Dacryocystitis</a></li>
                            <li><a href="/en/blog/degeneratsiyai_makulyari.php">Macular Degeneration</a></li>
                            <li><a href="/en/blog/depression.php">Depression</a></li>
                            <li><a href="/en/blog/disleksiya.php">Dyslexia</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>G</h3>
                        <ul>
                            <li><a href="/en/blog/zakhmi_meda_(yazva_zheludka).php">Stomach Ulcer</a></li>
                            <li><a href="/en/blog/zakhmi_rudai_duvozdahangushta.php">Duodenal Ulcer</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>I</h3>
                        <ul>
                            <li><a href="/en/blog/miocardial-infarction.php">Myocardial Infarction</a></li>
                            <li><a href="/en/blog/insult.php">Stroke</a></li>
                            <li><a href="/en/blog/infeksiyai_shadidi_virusii_respiratori_(orvi).php">Acute Viral Respiratory Infection (ARVI)</a></li>
                            <li><a href="/en/blog/ikhtiloli_bipolyari.php">Bipolar Disorder</a></li>
                            <li><a href="/en/blog/ishemiyai_dil.php">Ischemic Heart Disease</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>C</h3>
                        <ul>
                            <li><a href="/en/blog/cataracta.php">Cataract</a></li>
                            <li><a href="/en/blog/conjunctivitis.php">Conjunctivitis</a></li>
                            <li><a href="/en/blog/keratit.php">Keratitis</a></li>
                            <li><a href="/en/blog/kolit:_iltihobi_rudai_ghafs.php">Colitis: Inflammation of the Colon</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>L</h3>
                        <ul>
                            <li><a href="/en/blog/laringit.php">Laryngitis</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>M</h3>
                        <ul>
                            <li><a href="/en/blog/migren.php">Migraine</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>H</h3>
                        <ul>
                            <li><a href="/en/blog/norasoii_dil.php">Heart Failure</a></li>
                            <li><a href="/en/blog/norasoii_jigar.php">Liver Failure</a></li>
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>O</h3>
                        <ul>
                            <li><a href="/en/blog/otoskleroz.php">Otosclerosis</a></li> 
                            <li><a href="/en/blog/osteoartrit.php">Osteoarthritis</a></li> 
                            <li><a href="/en/blog/otit.php">Otitis</a></li> 
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>P</h3>
                        <ul>
                            <li><a href="/en/blog/pankreatit.php">Pancreatitis</a></li> 
                            <li><a href="/en/blog/pnevmoniya.php">Pneumonia</a></li> 
                            <li><a href="/en/blog/podagra.php">Gout</a></li> 
                            <li><a href="/en/blog/ptoz.php">Ptosis</a></li> 
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>R</h3>
                        <ul>
                            <li><a href="/en/blog/rinit.php">Rhinitis</a></li> 
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>C</h3>
                        <ul>
                            <li><a href="/en/blog/saratoni_gurda.php">Kidney Cancer</a></li> 
                            <li><a href="/en/blog/saratoni_jigar.php">Liver Cancer</a></li> 
                            <li><a href="/en/blog/saratoni_masona.php">Bladder Cancer</a></li> 
                            <li><a href="/en/blog/saratoni_meda.php">Stomach Cancer</a></li> 
                            <li><a href="/en/blog/saratoni_ruda.php">Colon Cancer</a></li> 
                            <li><a href="/en/blog/saratoni_shush.php">Pancreatic Cancer</a></li> 
                            <li><a href="/en/blog/saratoni_sina_(rak_molochnoy_zhelezy).php">Breast Cancer</a></li> 
                            <li><a href="/en/blog/sfenoidit.php">Sphenoiditis</a></li> 
                            <li><a href="/en/blog/sirrozi_jigar.php">Liver Cirrhosis</a></li> 
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>T</h3>
                        <ul>
                            <li><a href="/en/blog/takhikardiya.php">Tachycardia</a></li> 
                            <li><a href="/en/blog/trakheit.php">Tracheitis</a></li> 
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>F</h3>
                        <ul>
                            <li><a href="/en/blog/fibrozi_jigar.php">Liver Fibrosis</a></li> 
                            <li><a href="/en/blog/frontit.php">Frontal Sinusitis</a></li> 
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>C</h3>
                        <ul>
                            <li><a href="/en/blog/shamolzani_(prostuda).php">Common Cold</a></li> 
                            <li><a href="/en/blog/shizofreniya.php">Schizophrenia</a></li> 
                        </ul>
                    </div>
                    
                    <div class="category_group"> 
                        <h3>E</h3>
                        <ul>
                            <li><a href="/en/blog/ezofagit.php">Esophagitis</a></li> 
                            <li><a href="/en/blog/epilepsiya.php">Epilepsy</a></li>
                            <li><a href="/en/blog/etmoidit.php">Ethmoiditis</a></li>
                        </ul>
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