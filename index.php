<?php
include "users.php";
include "functions.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile Card Generator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Profile Card Generator</h1>

<div class="container">
<?php
foreach ($users as $user) {
    generateCard($user);
}
?>
</div>

</body>
</html>