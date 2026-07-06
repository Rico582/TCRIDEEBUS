<?php

function filterScheldwoorden($text) {
    $badwords = ["klootzak", "eikel", "lul", "tering", "kanker"];
    return str_ireplace($badwords, "***", $text);
}

function bbcode($text) {
    $text = htmlspecialchars($text);

    // BBCode
    $bb = [
        '/

\[b\]

(.*?)

\[\/b\]

/is' => '<strong>$1</strong>',
        '/

\[i\]

(.*?)

\[\/i\]

/is' => '<em>$1</em>',
        '/

\[color=(.*?)\]

(.*?)

\[\/color\]

/is' => '<span style="color:$1">$2</span>',
        '/

\[size=(.*?)\]

(.*?)

\[\/size\]

/is' => '<span style="font-size:$1px">$2</span>',
    ];

    foreach ($bb as $code => $replace) {
        $text = preg_replace($code, $replace, $text);
    }

    // Smileys
    $smileys = [
        ':)' => '<img src="smileys/smile.png" alt=":)" />',
        ':(' => '<img src="smileys/sad.png" alt=":(" />',
        ':o' => '<img src="smileys/wow.png" alt=":o" />'
    ];

    return str_replace(array_keys($smileys), array_values($smileys), $text);
}

?>
