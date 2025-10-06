<?php

// --- CONFIGURATION ---
$dataFile = 'data.json'; // The file where submissions are saved in JSON format.

// --- DATA PROCESSING AND SAVING ---

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 1. Collect and Prepare Data ---
    $submissionData = [
        'full_name'       => htmlspecialchars($_POST['name'] ?? ''),
        'dob'             => htmlspecialchars($_POST['dob'] ?? ''),
        'gender'          => htmlspecialchars($_POST['gender'] ?? ''),
        'father_name'     => htmlspecialchars($_POST['father'] ?? ''),
        'mother_name'     => htmlspecialchars($_POST['mother'] ?? ''),
        'guardian_name'   => htmlspecialchars($_POST['guardian'] ?? ''),
        'mobile_number'   => htmlspecialchars($_POST['number'] ?? ''),
        'address'         => htmlspecialchars($_POST['address'] ?? ''),
        'email_id'        => htmlspecialchars($_POST['mail'] ?? ''),
        'main_course'     => 'None Selected',
        'sub_course'      => 'N/A',
        'activities'      => []
    ];
    
    // Handle dynamic course selection
    $mainCourse = $_POST['course'] ?? '';
    $submissionData['main_course'] = $mainCourse;

    if ($mainCourse === 'ug' && isset($_POST['ugCourse'])) {
        $submissionData['sub_course'] = htmlspecialchars($_POST['ugCourse']);
        $submissionData['main_course'] = 'Undergraduate (' . strtoupper($mainCourse) . ')';
    } elseif ($mainCourse === 'pg' && isset($_POST['pgCourse'])) {
        $submissionData['sub_course'] = htmlspecialchars($_POST['pgCourse']);
        $submissionData['main_course'] = 'Postgraduate (' . strtoupper($mainCourse) . ')';
    }

    // Handle checkboxes (activities)
    if (isset($_POST['activity']) && is_array($_POST['activity'])) {
        $submissionData['activities'] = array_map('htmlspecialchars', $_POST['activity']);
    }
    
    // --- 2. Read Existing Data ---
    $existingData = [];
    if (file_exists($dataFile)) {
        // Read the file content
        $jsonContent = file_get_contents($dataFile);
        
        // Decode it; if decoding fails, it remains an empty array.
        $decodedData = json_decode($jsonContent, true);
        if (is_array($decodedData)) {
            $existingData = $decodedData;
        }
    }
    
    // --- 3. Append New Data and Save ---
    
    // Add the new submission to the array
    $existingData[] = $submissionData;

    // Encode the entire array back to JSON format
    $newJsonContent = json_encode($existingData, JSON_PRETTY_PRINT);

    // Save the new JSON content to the file
    if (file_put_contents($dataFile, $newJsonContent, LOCK_EX) !== false) {
        // Redirect to read.php on success
        header("Location: read.php?status=success");
        exit;
    } else {
        // Redirect to read.php with an error status if saving failed
        header("Location: read.php?status=error");
        exit;
    }
} else {
    // If accessed directly without POST data, redirect to the form 
    header("Location: index.html"); 
    exit;
}

?>