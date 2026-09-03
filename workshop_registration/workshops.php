
<?php

include "db.php";

$sql = "SELECT * FROM workshops";

$result = mysqli_query($conn, $sql);

$workshops = [];

while ($row = mysqli_fetch_assoc($result)) {

    $workshops[] = $row;

}

header("Content-Type: application/json");

echo json_encode($workshops);

?>