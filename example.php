
<?php
if (count($flight_id) > 0) {
    $connecting = $_SESSION['connecting_id'];
    $parent_flight_id = null;

    if ($index == 0) {
        $parent_flight_id = $single_flight_id;

        $stmt = mysqli_stmt_init($conn);
        $sql = 'INSERT INTO ticket (passenger_id,flight_id,seat_no,cost,class,user_id,connecting_id,perant_flight_id) VALUES (?,?,?,?,?,?,?,?)';

        if (!mysqli_stmt_prepare($stmt, $sql)) {
            header('Location: ../payment.php?error=sqlerror');
            exit();
        } else {
            mysqli_stmt_bind_param($stmt, 'iisisiii', $pass_id, $single_flight_id, $new_seat, $price, $class, $_SESSION['userId'], $connecting, $parent_flight_id);
            mysqli_stmt_execute($stmt);
            $flag = true;
        }
    } // ✅ Make sure this is properly closed before any else
}
?>