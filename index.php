<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php</title>
</head>
<body>
    <?php
    
    // constant in php
   define('name','sara2');
    ?>
    <h1>Hi! <?php echo name ?></h1>
    <h1><?php  echo 'hollo word'?></h1>
    <h2>current date is : <?php echo date('D, d M Y H:i:s') ?></h2>
    <?php $text='hello word' ?>
    <p>the number of caracter for hello word is : <?php echo strlen($text) ?></p>
    <?php 
     $origin="my name is noura and I'am developpeuse " ;
    $modify= str_replace('noura','sara',$origin)
    ?>
    <h3><?php echo $modify ?></h3>
    <?php 
    $array=array('noura','sara','karima')
    ?>
    <h2><?php echo $array[0] ?></h2>
     <h2><?php echo count($array) ?></h2>
     <h2><?php array_push($array,'haifda');
     print_r($array)
     ?></h2>
     <!-- day 5 (function in php)-->
      <?php
           function  add($a,$b){
            return $a + $b ;
           }
          $result= add(4,5);
          echo $result;
      ?>
       <?php
          function defaultFunction($name='noura'){
            echo "hi! $name";
          }
          $default=defaultFunction('bassam') 
      ?>
      <h1><?php echo $default ?></h1>
       <?php
       $GlobalVariable="i'am global variable";
       function testGlobale(){
        $LocalVariable="i'am local variable";
        echo $LocalVariable;
        global $GlobalVariable;
        echo $GlobalVariable;
       }
       testGlobale()
       ?>
       <?php
             $nombres=array(1,2,3,4,5);
             $carre=function($nombres){
                
                foreach($nombres as $nombre){
                    return $nombre^2;
                }
                
             };
             //echo $carre;
       ?>
       


</body>
</html>
