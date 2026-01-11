
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>personalbio file handling</title>
</head>
<style>
    body {
    font-family: Arial;
    background: #c0e5c7ff;
    padding: 30px;
}

.container {
    width: 70%;
    margin: auto;
}

.box {
    background: white;
    padding: 20px;
    margin-bottom: 20px;
    border: 5px solid #44a152ff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

h1 {
    text-align: center;
    margin-bottom: 30px;
    color: #025110ff;
    font-size: 40px;
}
h1 span{
    color: #69bd02ff;
}

pre {
    background: #eee;
    padding: 15px;
}

.error {
    background: #ffdddd;
    padding: 15px;
    border-left: 5px solid red;
}

</style>
<body>

<div class="container">
    <h1>My Bio <span >(File Handling)</span></h1>  
</div>



<?php
    $path = "bio.txt";

    if (!file_exists($path)) {
        echo "<p class='error'>File not found!</p>";
        exit;
    }

    // Method 1
    $method1 = file_get_contents($path);
    echo "<div class='box'>
            <h2>Method 1: file_get_contents()</h2>
            <pre>$method1</pre>
         </div>";

    // Method 2 (fopen)
    $handle = fopen($path, "r");
    $data = "";

    while (!feof($handle)) {
        $data .= fgets($handle);
    }
    fclose($handle);

    echo "<div class='box'>
            <h2>Method 2: fopen + fgets()</h2>
            <pre>$data</pre>
         </div>"
    ?>




</body>
</html>
