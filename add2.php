<html>
<?php
if(isset($_GET['add'])){
$o=$_GET['t2'];
$a=$_GET['t3'];
$b=mysqli_connect('localhost','root','seeditsolution','salleproduct');
$c="update salle set total=total+$a where productID='$o'";
$d=mysqli_query($b,$c);
if($d){
    echo"added";
}
else{
    echo"notsaved";
    }}
?>

<?php
if(isset($_GET['subtract'])){
$o=$_GET['t2'];
$a=$_GET['t3'];
$b=mysqli_connect('localhost','root','seeditsolution','salleproduct');
$c="update salle set total=total-$a where productID='$o'";
$d=mysqli_query($b,$c);
if($d){
    echo"subtracted";
}
else{
    echo"notsaved";
    }
}

?>
    </html>