 <!DOCTYPE html>
<html lang="hr">
<head>
  <meta charset="UTF-8" />
  <title>Ocjena </title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="description" content="" />
  <link rel="icon" href="favicon.png">
</head>
<body>
 <?php


$ocjena = 3 ;

$opisOcjena = "  " ;

switch ( $ocjena ) {

case 1 : 
    $opisOcjena = "<h2>Nedovoljan (1). Ti si šaban. <h2>" ;
    break ; 

case 2 : 
    $opisOcjena = "<h2> Dovoljan (2). Ti si šaban i pol. <h2>" ;
    break ;

case 3 :
    $opisOcjena = " <h2>Dobar (3). Ti si dobar šaban.<h2> " ;
    break ;

case 4 :
    $opisOcjena = "<h2> Vrlo dobar (4). Bravo šabane. <h2>" ;
    break ;
   
case 5 :
    $opisOcjena = "<h2> Odličan (5). Odlično šabane. <h2>" ;    
 
    break ;

    default :
    $opisOcjena = " <h2>Nepoznata ocjena ! Molimo unesite broj od 1 do 5 <h2>" ;
}
echo "<h2>$opisOcjena<h2>"
?>
</body>
</html>
 




