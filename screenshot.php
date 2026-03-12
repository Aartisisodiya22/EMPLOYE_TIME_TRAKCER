<?php
// Start the session
session_start();
$id = ($_SESSION["id"]) ?? '';
?>
<?php 
if ($id) {
    // Capture a screenshot of the entire screen
    $screenshot = imagegrabscreen();

    if ($screenshot !== false) {

        $file_path = 'screenshots/'.$id; 
  
        // Checking whether file exists or not \
        if (!file_exists($file_path)) { 
            // Create a new file or direcotry 
            mkdir($file_path, 0777, true); 
        }
        // Define the filename for the saved screenshot
        $filename = 'screenshots/'.$id.'/'.date('Y_m_d_H_i_s') .'_screenshot.png';
        // Save the screenshot to a public directory
        imagepng($screenshot, $filename);

        // Free the memory used by the screenshot resource
        imagedestroy($screenshot);
    return "Screenshot captured and saved as $filename";
    } else {
        return "Failed to capture a screenshot.";
    }
}
?>