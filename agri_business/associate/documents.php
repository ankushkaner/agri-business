<?php
include "../config/db.php";

if ($_POST) {
  $aadhar = "uploads/aadhar/".time().$_FILES['aadhar']['name'];
  move_uploaded_file($_FILES['aadhar']['tmp_name'], "../".$aadhar);

  $conn->query("INSERT INTO documents(farmer_id,aadhar,pan,bank_details)
  VALUES($_POST[farmer_id],'$aadhar','PAN','$_POST[bank]')");
}
?>

<form method="POST" enctype="multipart/form-data">
  <input name="farmer_id" placeholder="Farmer ID"><br>
  <input type="file" name="aadhar"><br>
  <textarea name="bank" placeholder="Bank Details"></textarea><br>
  <button>Upload</button>
</form>
