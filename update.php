<?php
include_once('config.php');

if (isset($_POST['submit1'])) {
    $id = $_POST['id'];
    $event_name = $_POST['event_name'];
    $event_desc = $_POST['event_desc'];
    $event_date = $_POST['event_date'];
    $event_location = $_POST['event_location'];

    // Keep the old image by default
    $event_image = $_POST['current_image'] ?? '';

    // Handle uploaded image
    if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] == 0) {
        $event_image = time() . '_' . $_FILES['event_image']['name'];
        move_uploaded_file($_FILES['event_image']['tmp_name'], 'event_images/' . $event_image);
    }

    $sql = "UPDATE events 
            SET event_name=:event_name, event_desc=:event_desc, event_date=:event_date, 
                event_location=:event_location, event_image=:event_image 
            WHERE id=:id";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':event_name', $event_name);
    $stmt->bindParam(':event_desc', $event_desc);
    $stmt->bindParam(':event_date', $event_date);
    $stmt->bindParam(':event_location', $event_location);
    $stmt->bindParam(':event_image', $event_image);
    $stmt->execute();

    header("Location: home.php");
    exit;
}
?>
