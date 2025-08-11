<?php

session_start();
$user = $_SESSION["user"];
include 'database_connection.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['current_date'])) {
    // Get the current date from the POST request
    $currentDate = $_POST['current_date'];

    // SQL query to get the date from the database
    $sql = "SELECT id, end FROM check_info WHERE user_id = '$user'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Fetch the date from the database
        $row = $result->fetch_assoc();
        $eventDate = $row['end'];
        $id = $row['id'];

        // Convert the dates to DateTime objects
        $eventDateTime = new DateTime($eventDate);
        $currentDateTime = new DateTime($currentDate);

        // Calculate the date 5 days after the event date
        $fiveDaysAfterEvent = clone $eventDateTime;
        $fiveDaysAfterEvent->modify('+5 days');

        // Compare the dates
        if ($currentDateTime == $fiveDaysAfterEvent) {
            $sql = "DELETE FROM check_info WHERE user_id='$user' AND end='$eventDate'";
            if ($conn->query($sql) === TRUE) {
                $sql = "DELETE FROM orders WHERE user_id='$user' AND check_id=$id";
                if ($conn->query($sql) === TRUE) {
                    echo "Records deleted successfully.";
                } else {
                    echo "Error deleting record: " . $conn->error;
                }
            } else {
                echo "Error deleting record: " . $conn->error;
            }
        } elseif ($eventDateTime < $currentDateTime) {
            echo "The event date ($eventDate) is earlier than the current date ($currentDate).";
        } elseif ($eventDateTime > $currentDateTime) {
            echo "The event date ($eventDate) is later than the current date ($currentDate).";
        } else {
            echo "The event date ($eventDate) is the same as the current date ($currentDate).";
        }
    } else {
        echo "No records found.";
    }

    // Close the connection
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
