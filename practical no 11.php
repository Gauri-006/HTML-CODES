<?php
// Original string
$str = "Hello, Welcome to PHP Programming!";

echo "Original String: " . $str . "<br><br>";
// 1. String Length
echo "Length: " . strlen($str) . "<br>";

// 2. Convert to Uppercase
echo "Uppercase: " . strtoupper($str) . "<br>";

// 3. Convert to Lowercase
echo "Lowercase: " . strtolower($str) . "<br>";

// 4. Reverse String
echo "Reversed: " . strrev($str) . "<br>";

// 5. Find Position of a Word
echo "Position of 'PHP': " . strpos($str, "PHP") . "<br>";

// 6. Replace Word
echo "After Replace: " . str_replace("PHP", "Java", $str) . "<br>";

// 7. Substring
echo "Substring (0-5): " . substr($str, 0, 5) . "<br>";

// 8. Trim Spaces
$spaceStr = " Hello World ";
echo "Trimmed String: '" . trim($spaceStr) . "'<br>";

// 9. Count Words
echo "Word Count: " . str_word_count($str) . "<br>";

// 10. Compare Strings
$str2 = "hello, welcome to php programming!";
if (strcasecmp($str, $str2) == 0) {
echo "Strings are equal (case-insensitive)<br>";
} else {
echo "Strings are not equal<br>";
}
?>
