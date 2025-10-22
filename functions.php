<?php

/*$sura=$_POST['chapter_number'];
$aya=$_POST['verse_number'];*/

/*if(isset($_POST['search'])){
    $mt=$conn->perpare(query: 'SELECT verse,id FROM text WHERE chapter_number=?&&verse_number=?');
    $mt->bind_param(types: 'ss',vars: &$sura,&$aya);
   $mt->execute();
   $mt->bind_result(var: &$verse);
   if($mt->fetch()){
    echo????
   }
}
}*/

//Get input
$chapter=$_POST['chapter_number'] ??'';
$verse=$_POST['verse_number'] ??'';

//Query
$sql="SELECT verse FROM text WHERE chapter_number=? AND verse_number=?";
$stmt=$conn->prepare($sql);
$stmt->bind_param("ii", $chapter, $verse);
$stmt->execute();
$result= $stmt->get_result();

//output
if($row= $result->fetch_assoc()){
    echo $row['verse'];
    $aya=$row['verse'];
}
else{
    echo "Verse not found";
}
$stmt->close();
$conn->close();
?>