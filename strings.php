<?php

function countVowelsInArray(array $stringArray): array
{
    $vowels = ['a', 'e', 'i', 'o', 'u'];
    $vowelCounts = [];

    foreach ($stringArray as $index => $str) {
        $currentVowelCount = 0;
        $lowerStr = strtolower($str); // Convert to lowercase for case-insensitive counting

        for ($i = 0; $i < strlen($lowerStr); $i++) {
            if (in_array($lowerStr[$i], $vowels)) {
                $currentVowelCount++;
            }
        }
        $vowelCounts[$index] = $currentVowelCount;
    }

    return $vowelCounts;
}


// Example usage:
$myArray = ["Hello", "World", "PHP", "Programming"];
$result = countVowelsInArray($myArray);

foreach ($result as $key => $count) {
    echo "Original String: '{$myArray[$key]}', Vowel Count: {$count}".PHP_EOL;
}

foreach ($myArray as &$str) {
     $str = strrev($str);
     echo "Reversed String: $str\n";
}
?>