<?php

$upload_directory = getcwd() . '/uploads/';
$relative_path = 'uploads/'; // Fixed: Removed leading slash for relative URL resolution

if (!is_dir($upload_directory)) {
    mkdir($upload_directory, 0755, true);
}

function handle_upload($field_name, $upload_directory, $relative_path) {
    if (!isset($_FILES[$field_name]) || $_FILES[$field_name]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $original_name = basename($_FILES[$field_name]['name']);
    $destination = $upload_directory . $original_name;
    $temporary_file = $_FILES[$field_name]['tmp_name'];

    if (move_uploaded_file($temporary_file, $destination)) {
        return $relative_path . $original_name;
    }

    return false;
}

$text_file_path  = handle_upload('text_file', $upload_directory, $relative_path);
$pdf_file_path   = handle_upload('pdf_file', $upload_directory, $relative_path);
$audio_file_path = handle_upload('audio_file', $upload_directory, $relative_path);
$image_file_path = handle_upload('image_file', $upload_directory, $relative_path);
$video_file_path = handle_upload('video_file', $upload_directory, $relative_path);
?>
<html>
<head>
    <meta charset="utf-8">
    <title>IPT10 Laboratory Activity #3B</title>
    <link rel="stylesheet" href="https://assets.ubuntu.com/v1/vanilla-framework-version-4.15.0.min.css" />
</head>
<body>
<div class="u-fixed-width">
    <h4>Uploaded Files</h4>

    <!-- Text File Display -->
    <?php if ($text_file_path === false): ?>
        <p>Failed to upload text file.</p>
    <?php elseif ($text_file_path): ?>
        <h5>Text File</h5>
        <textarea cols="70" rows="15"><?php echo htmlspecialchars(file_get_contents($upload_directory . basename($text_file_path))); ?></textarea>
    <?php endif; ?>

    <!-- PDF File Display -->
    <?php if ($pdf_file_path === false): ?>
        <p>Failed to upload PDF file.</p>
    <?php elseif ($pdf_file_path): ?>
        <h5>PDF File</h5>
        <embed src="<?php echo htmlspecialchars($pdf_file_path); ?>" type="application/pdf" width="100%" height="500px" />
    <?php endif; ?>

    <!-- Audio File Display -->
    <?php if ($audio_file_path === false): ?>
        <p>Failed to upload audio file.</p>
    <?php elseif ($audio_file_path): ?>
        <h5>Audio File</h5>
        <audio controls>
            <source src="<?php echo htmlspecialchars($audio_file_path); ?>" type="audio/mpeg">
            Your browser does not support the audio tag.
        </audio>
    <?php endif; ?>

    <!-- Image File Display -->
    <?php if ($image_file_path === false): ?>
        <p>Failed to upload image file.</p>
    <?php elseif ($image_file_path): ?>
        <h5>Image File</h5>
        <img src="<?php echo htmlspecialchars($image_file_path); ?>" alt="Uploaded image" style="max-width: 100%;" />
    <?php endif; ?>

    <!-- Video File Display -->
    <?php if ($video_file_path === false): ?>
        <p>Failed to upload video file.</p>
    <?php elseif ($video_file_path): ?>
        <h5>Video File</h5>
        <video width="480" controls>
            <source src="<?php echo htmlspecialchars($video_file_path); ?>" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    <?php endif; ?>

    <?php if (!$text_file_path && !$pdf_file_path && !$audio_file_path && !$image_file_path && !$video_file_path): ?>
        <p>No files were uploaded.</p>
    <?php endif; ?>

    <p style="margin-top: 20px;"><a href="index.php" class="p-button">Upload more files</a></p>
</div>
</body>
</html>