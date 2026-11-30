<?php
  
// In this kata, you have to write a function. It accepts a string parameter.

// Task
// The function maintains a flag, initially set to 1, and iterates through the given string, performing the following steps for each character:

// If the character is an alphabet letter ([a-zA-Z]):
// If the flag is 1, convert it to uppercase.
// If the flag is 0, convert it to lowercase.
// Toggle the flag after processing the character.
// If the character is not an alphabet letter, leave it unchanged and reset the flag to 1.
// The function returns the modified string after processing all characters.

// Examples
// "aaa" ==> "AaA"
// "AAA" ==> "AaA"
// "BbB" ==> "BbB"
// "aaa-bbb-ccc" ==> "AaA-BbB-CcC"
// "AaA-BbB-CcC" ==> "AaA-BbB-CcC"
// "eeee-ffff-gggg" ==> "EeEe-FfFf-GgGg"
// "EeEe-FfFf-GgGg" ==> "EeEe-FfFf-GgGg"
// "qwe123asdf456zxc" ==> "QwE123AsDf456ZxC"
// "Hello World" ==> "HeLlO WoRlD"
  
function uglify_word(string $str): string
{
    // Track the position of the current letter within its word.
    // Non-letters and hyphens reset the alternating-case pattern.
  $charIndex = 0 ;

    // Visit each character in the input string from left to right.
    for($i = 0; $i < strlen($str); $i++){
  
        // Start the next word's pattern after a hyphen.
        if($str[$i] === "-"){      
            $charIndex =0;
            continue;
        }

        // Alternate uppercase and lowercase for letters only.
        if (ctype_alpha($str[$i])) {
         $str[$i] = ($charIndex % 2 === 0) 
                ? strtoupper($str[$i]) 
                : strtolower($str[$i]);
             $charIndex++; 
        }  else {
            // Leave other characters unchanged and restart the pattern.
            $charIndex =0;  
        }
        
    }
    // Return the updated string.
    return $str;    
}
