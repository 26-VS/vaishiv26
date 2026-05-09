<?php
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $short_desc = mysqli_real_escape_string($conn, $_POST['short_description']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $target_dir = "uploads/";
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $image_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        
        $sql = "INSERT INTO blogs (title, category, short_description, content, image) 
                VALUES ('$title', '$category', '$short_desc', '$content', '$image_name')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('ब्लॉग यशस्वीरित्या सेव्ह झाला!'); window.location.href='index.php';</script>";
        } else {
            echo "डेटाबेसमध्ये माहिती भरताना चूक झाली: " . mysqli_error($conn);
        }

    } else {
        echo "इमेज अपलोड होऊ शकली नाही. कृपया 'uploads' फोल्डर असल्याची खात्री करा.";
    }
}
?>

