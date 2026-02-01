<html>
    <form>
        <input type="text" name="t1">
        <input type="submit" value="search" name="add">
    </form>


    <form action="add2.php"> 
    <?php
    if(isset($_GET['add'])){
      $a=$_GET['t1'];
      $b=mysqli_connect('localhost', 'root','seeditsolution','salleproduct');
   $c="select * from salle where productID='$a'";
   $d=mysqli_query($b,$c);

   while($row=mysqli_fetch_array($d)){
       echo"
       product: $row[productID] <br>
       <input type='hidden' name='t2' value='$row[productID]'/>
       productname: $row[productNAME]<br>
       price:$row[price]<br>
       tatal:$row[total]<br>
       <input type='text' name='t3' placeholder='Add quntity'>
       <input type='submit' value='add' name='add'>
       <input type='submit' value='subtract' name='subtract'>
       ";
       }}
   ?>
</form>
</html>