<?php
include("../layouts/a_header.php");
?>

<form action="add.php" method="POST" enctype="multipart/form-data" class="card mx-auto p-2" style="width: 70%;">

  <div class="mb-3">
    <label class="form-label">Mavzu</label>
    <input type="text" class="form-control" name="mavzu">
  </div>

  <div class="mb-3">
    <label class="form-label">Rasm</label><br>
    <input type="file" name="img">
  </div>

  <div class="mb-3">
    <label class="form-label">Information</label>
    <input type="text" class="form-control" name="info">
  </div>

  <button type="submit" name="submit" class="btn btn-primary" style="width:200px; margin-left:75%">Submit</button>

</form>

</body>
</html>