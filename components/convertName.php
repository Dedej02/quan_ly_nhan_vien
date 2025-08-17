<?php

function convertName($fullName) {
    // Split the full name into parts
    $nameParts = explode(' ', trim($fullName));
    
    // Initialize an array to hold the initials and last name
    $initials = [];
    
    // Loop through all parts except the last one
    $numParts = count($nameParts);
    for ($i = 0; $i < $numParts - 1; $i++) {
        $part = $nameParts[$i];
        // Add the initial of each part, with a period following it
        $initials[] = strtoupper($part[0]) . '.';
    }
    
    // The last part is the last name
    $lastName = $nameParts[$numParts - 1];
    
    // Combine all initials with the last name
    $result = implode('', $initials) . $lastName;
    
    return $result;
}

?>