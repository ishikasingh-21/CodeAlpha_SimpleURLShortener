<?php
include "db.php";

$code = basename($_SERVER['REQUEST_URI']);

$sql = "SELECT long_url FROM urls WHERE short_code='$code'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    header("Location: ".$row['long_url']);
} else {
    echo "URL not found";
}
?>