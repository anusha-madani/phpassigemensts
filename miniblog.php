 <?php
$post = "blogpost.txt";
$commentfile = "blogcomments.txt";

if (isset($_POST['postBtn'])) {
    $text = trim($_POST['postText']);
    if ($text !== "") {
        file_put_contents($post, $text);
    }
}
if (isset($_POST['commentbtn'])) {
    $info = trim($_POST['commentText']);
    if ($info !== "") {
        file_put_contents($commentfile, $info . "\n", FILE_APPEND);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>blog App</title>
</head>
<style>
    body {
    font-family: Arial;
    background: #cbb3c4ff;
    padding: 30px;
}

.container {
    width: 55%;
    margin: auto;
}

h1 {
    text-align: center;
    margin-bottom: 20px;
}

/* Post Box */
.post-box {
    background: white;
    padding: 20px;
    border: 5px solid #a331a3ff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.post-box textarea {
    width: 90%;
    height: 80px;
    padding: 10px;
    border: 1px solid #000000ff;
    resize: none;
}

.post-box button {
    margin-top: 10px;
    padding: 10px 20px;
    background: #a578a5ff;
    color: white;
    border: none;
    cursor: pointer;
}
.post-card {
    background: white;
    padding: 20px;
    margin-top: 20px;
    border: 5px solid #a331a3ff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

/* Comment Section */
.comment-box {
    margin-top: 20px;
    display: flex;
    gap: 10px;
}

.comment-box input {
    flex: 1;
    padding: 10px;
    border: 1px solid black;
}

.comment-box button {
    padding: 10px 20px;
    background: #52493bff;
    color: white;
    border: none;
    cursor: pointer;
}

.comment {
    background: #fff;
    margin-top: 10px;
    padding: 10px;
    border-left: 4px solid #5f431aff;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}

.no-post {
    background: #ffe6e6;
    padding: 10px;
    border-left: 5px solid red;
}

</style>
<body>


<div class="container">

    <h1>Mini Blog App</h1>

    <form method="POST" class="post-box">
        <h2>What's on your mind</h2>
        <textarea name="postText" placeholder="What's on your mind?"></textarea>
        <button name="postBtn">Post</button>
    </form>

  

    
    <?php
    if (!file_exists($post) || filesize($post) == 0) {
        echo "<p class='no-post'>No post found.</p>";
    } 
    else {
        $post = file_get_contents($post);

        echo "
        <div class='post-card'>
            <h2>Your Post</h2>
            <p>$post</p>
        </div>
        ";
    }
       
     echo "<h3>Comments</h3>";

        echo "
        <form method='POST' class='comment-box'>
            <input type='text' name='commentText' placeholder='Write a comment...'>
            <button name='commentbtn'>Comment</button>
        </form>
     
          ";


        if (file_exists($commentfile)) {
          $comments = file($commentfile,);
         foreach ($comments as $comms) {
          echo "<div class='comment'>$comms</div>";
    }
}

    
        
    ?>

    
</body>
</html>
 