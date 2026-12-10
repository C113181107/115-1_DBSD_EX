<?php
if(isset($_POST["Query"])){

}else{
    $sql = "SELECT + FROM students";
}

?>

<form>
    <textarea name="Sql" cols="50">
         <?php echo $sql ?>
      </textarea>
    <input type="submit" name="Query" value="OK">
</form>