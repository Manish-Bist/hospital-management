<?php
include('include/config.php');

if(!empty($_POST["hospital"])) 
{

 $sql=mysqli_query($con,"select hospital_name from doctors where id='".$_POST['hospital']."'");
 while($row=mysqli_fetch_array($sql))
 	{?>
 <option value="<?php echo htmlentities($row['docFees']); ?>"><?php echo htmlentities($row['hospital_name']); ?></option>
  <?php
}
}?>