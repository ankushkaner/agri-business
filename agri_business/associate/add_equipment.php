<?php
include "../config/db.php";

if ($_POST) {
  $conn->query("INSERT INTO equipment(farmer_id,equipment_name,tracker_no)
                VALUES($_POST[farmer_id],'$_POST[equipment]','$_POST[tracker]')");
}
?>

<form method="POST">
  <input name="farmer_id" placeholder="Farmer ID">
  <input name="equipment" placeholder="Equipment Name">
  <input name="tracker" placeholder="Tracker No">
  <button>Add Equipment</button>
</form>
