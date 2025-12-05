<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      <il><a href="index.html">index</a></il>
        <il><a href="contact.php">contact</a></il>
        <il><a href="contact-sent.php">contact sent</a></il>
    <?php
    
echo "<h1>"  . "About"  . "</>";

$indexedArray = (
    ("Lorem ipsum dolor sit amet.")
    ("Lorem ipsum dolor sit amet, consectetur adipisicing.")
    ("Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam, iusto.")

);
foreach ($indexedArray as $key) {
    echo "<p>" . ($indexedArray()) . "</p>";
}

    ?>
</body>
</html>