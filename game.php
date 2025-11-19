<?php

session_start();

if (!isset($_SESSION['random_number'])) {
    $_SESSION['random_number'] = rand(1, 100); 
    $_SESSION['attempts'] = 0; 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $guess = $_POST['guess'];
   $_SESSION['attempts']++ ;
}

    $result = "";
    if ($guess < $_SESSION['random_number']) {
        $result = "Too Low! Try again.";
    }

    elseif ($guess > $_SESSION['random_number']) {
        $result = "Too High! Try again.";
    }

    else {
        $result = "Congratulations you guessed the number" . $_SESSION['random_number'] . "in" .  $_SESSION['attempts']
        . "attempts.";
        

        $log = "Guessed: $number in $attempts attempts on " . date("Y-m-d H:i:s") . "\n";
        file_put_contents("game_log.txt", $log, FILE_APPEND);

        session_unset();
        session_destroy();

        header("refresh:5; url=index.html");
    }


?>

<html>

<h1> Guess The Number! </h1>

<p><?php echo ($result) ?> </p>

<p><a href= "index.html">Guess again</a></p>


</html>