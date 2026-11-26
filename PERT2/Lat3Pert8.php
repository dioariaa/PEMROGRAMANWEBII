<?php
function repeat($text, $num = 10)
{
    echo "<ol>\r\n";

    for ($i = 0; $i < $num; $i++)
    {
        echo "<li>$text</li>\r\n";
    }

    echo "</ol>";
}

// Memanggil function dengan 2 argument
repeat("I'm the best", 15);

// Memanggil function dengan 1 argument
repeat("You're the man");
?>