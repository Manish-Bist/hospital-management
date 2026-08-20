<?php
include('include/config.php');
if(!empty($_POST["specilization"]) && !empty($_POST['hospital']))
{
$spid = $_POST['specilization'];
$hospital = $_POST['hospital'];
$query = "select doctorName,id from doctors where specilization='$spid' and hospital_name = '$hospital'";
 $sql=mysqli_query($con,$query);?>
 <option selected="selected">Select Doctor </option>
 <?php
 while($row=mysqli_fetch_array($sql))
 	{?>
  <option value="<?php echo htmlentities($row['id']); ?>"><?php echo htmlentities($row['doctorName']); ?></option>
  <?php
}
}
if(!empty($_POST["hospital_id"])) 
{

  $sql=mysqli_query($con,"select DoctorName,id from doctors where hospital_name='".$_POST['hospital_id']."'");?>
  <option selected="selected">Select Hospital </option>
  <?php
  while($row=mysqli_fetch_array($sql))
    {?>
   <option value="<?php echo htmlentities($row['id']); ?>"><?php echo htmlentities($row['hospital_name']); ?></option>
   <?php
}
}

if(!empty($_POST["doctor"])) 
{

 $sql=mysqli_query($con,"select docFees from doctors where id='".$_POST['doctor']."'");
 while($row=mysqli_fetch_array($sql))
 	{?>
 <option value="<?php echo htmlentities($row['docFees']); ?>"><?php echo htmlentities($row['docFees']); ?></option>
  <?php
}
}



?>

