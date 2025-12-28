<?php
include "db.php";

if (isset($_POST['submit'])) {
    $long_url = $_POST['long_url'];
    $short_code = substr(md5(time()), 0, 6);

    $sql = "INSERT INTO urls (long_url, short_code) VALUES ('$long_url', '$short_code')";
    mysqli_query($conn, $sql);

    echo "Short URL: <a href='http://localhost/url_shortener/$short_code'>
        http://localhost/url_shortener/$short_code</a>";
}
?>

<form method="post">
    <input type="text" name="long_url" placeholder="Enter long URL" required>
    <button name="submit">Shorten</button>
</form>