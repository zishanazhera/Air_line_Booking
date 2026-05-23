<?php include_once 'helpers/helper.php'; ?>
<?php subview('header.php'); ?>

<?php
if (isset($_SESSION['userId'])) {
  require 'helpers/init_conn_db.php';

  // ✅ Function to show combined ticket (main + connections)
  function show_combined_ticket($main_ticket, $conn_tickets, $conn) {
    $tickets_all = array_merge([$main_ticket], $conn_tickets);
    $flight_segments = [];

    // Fetch flight and passenger data for each segment
    foreach ($tickets_all as $ticket) {
        $flight_sql = 'SELECT * FROM Flight WHERE flight_id = ?';
        $stmt_flight = mysqli_stmt_init($conn);
        mysqli_stmt_prepare($stmt_flight, $flight_sql);
        mysqli_stmt_bind_param($stmt_flight, 'i', $ticket['flight_id']);
        mysqli_stmt_execute($stmt_flight);
        $res_flight = mysqli_stmt_get_result($stmt_flight);
        $flight = mysqli_fetch_assoc($res_flight);

        $pass_sql = 'SELECT * FROM Passenger_profile WHERE passenger_id = ?';
        $stmt_pass = mysqli_stmt_init($conn);
        mysqli_stmt_prepare($stmt_pass, $pass_sql);
        mysqli_stmt_bind_param($stmt_pass, 'i', $ticket['passenger_id']);
        mysqli_stmt_execute($stmt_pass);
        $res_pass = mysqli_stmt_get_result($stmt_pass);
        $passenger = mysqli_fetch_assoc($res_pass);

        $flight_segments[] = [
        'flight' => $flight,
        'ticket' => $ticket,
        'passenger' => $passenger
        ];
    }

    $class_txt = $main_ticket['class'] === 'E' ? 'ECONOMY' : 'BUSINESS';

    echo '<div class="row mb-5">
        <div class="col-10 out" style="background-color:#f9f9f9; padding:20px; border-radius:20px;">
        <div class="row">
            <div class="col"><h2 class="text-secondary mb-0 brand">Online Flight Booking</h2></div>
            <div class="col text-right"><h2 class="mb-0">'.$class_txt.' CLASS</h2></div>
        </div>
        <hr>';

    // Display each flight segment
    foreach ($flight_segments as $index => $segment) {
        $flight = $segment['flight'];
        $ticket = $segment['ticket'];
        $passenger = $segment['passenger'];

        $date_dep = substr($flight['departure'], 0, 10);
        $time_dep = substr($flight['departure'], 10, 6);
        $date_arr = substr($flight['arrivale'], 0, 10);
        $time_arr = substr($flight['arrivale'], 10, 6);

        echo '
        <div class="row mt-3">
            <div class="col-4"><p class="head">Airline</p><p class="txt">'.$flight['airline'].'</p></div>
            <div class="col-4"><p class="head">From</p><p class="txt">'.$flight['source'].'</p></div>
            <div class="col-4"><p class="head">To</p><p class="txt">'.$flight['Destination'].'</p></div>
        </div>
        <div class="row">
            <div class="col-4"><p class="head">Departure</p><p class="txt mb-1">'.$date_dep.'</p><p class="h5 font-weight-bold mb-3">'.$time_dep.'</p></div>
            <div class="col-4"><p class="head">Arrival</p><p class="txt mb-1">'.$date_arr.'</p><p class="h5 font-weight-bold mb-3">'.$time_arr.'</p></div>
            <div class="col-2"><p class="head">Gate</p><p class="txt">A22</p></div>
            <div class="col-2"><p class="head">Seat</p><p class="txt">'.$ticket['seat_no'].'</p></div>
        </div>
        <hr>';
    }

    // Passenger and board time info (use first segment)
    $main_passenger = $flight_segments[0]['passenger'];
    echo '
        <div class="row mt-3">
            <div class="col-8"><p class="head">Passenger</p><p class="h5 text-uppercase">'.$main_passenger['f_name'].' '.$main_passenger['m_name'].' '.$main_passenger['l_name'].'</p></div>
            <div class="col-4"><p class="head">Board Time</p><p class="txt">12:45</p></div>
        </div>
        </div>

        <div class="col-2">
        <div class="dropdown">
            <button class="btn btn-danger dropdown-toggle mt-2" type="button" data-toggle="dropdown">
            <i class="fa fa-ellipsis-v"></i>
            </button>
            <div class="dropdown-menu">
            <form class="px-4 py-3" action="ticket.php" method="post">
                <input type="hidden" name="ticket_id" value="'.$main_ticket['ticket_id'].'">
                <button class="btn btn-danger btn-sm" name="cancel_but"><i class="fa fa-trash"></i> Cancel Ticket</button>
            </form>
            <form class="px-4 py-3" action="e_ticket.php" target="_blank" method="post">
                <input type="hidden" name="ticket_id" value="'.$main_ticket['ticket_id'].'">
                <button class="btn btn-primary btn-sm w-100" name="print_but"><i class="fa fa-print"></i> Print Ticket</button>
            </form>
            </div>
        </div>
        </div>
    </div>';
    }
?>

<main>
  <div class="container mb-5">
    <h1 class="text-center text-light mt-4 mb-4">E-TICKETS</h1>

    <?php
    if (isset($_POST['cancel_but'])) {
        $ticket_id = $_POST['ticket_id'];

        // Fetch main ticket
        $stmt_main = mysqli_stmt_init($conn);
        $sql_main = 'SELECT * FROM Ticket WHERE ticket_id = ?';
        mysqli_stmt_prepare($stmt_main, $sql_main);
        mysqli_stmt_bind_param($stmt_main, 'i', $ticket_id);
        mysqli_stmt_execute($stmt_main);
        $res_main = mysqli_stmt_get_result($stmt_main);

        if ($main_ticket = mysqli_fetch_assoc($res_main)) {
            // Delete connecting tickets (if any)
            $sql_conn = 'SELECT * FROM Ticket WHERE perant_flight_id = ?';
            $stmt_conn = mysqli_stmt_init($conn);
            mysqli_stmt_prepare($stmt_conn, $sql_conn);
            mysqli_stmt_bind_param($stmt_conn, 'i', $main_ticket['ticket_id']);
            mysqli_stmt_execute($stmt_conn);
            $res_conn = mysqli_stmt_get_result($stmt_conn);

            while ($conn_ticket = mysqli_fetch_assoc($res_conn)) {
      // Delete passenger profile of connecting ticket
      $sql_del_pass = 'DELETE FROM Passenger_profile WHERE passenger_id = ?';
      $stmt_del_pass = mysqli_stmt_init($conn);
      mysqli_stmt_prepare($stmt_del_pass, $sql_del_pass);
      mysqli_stmt_bind_param($stmt_del_pass, 'i', $conn_ticket['passenger_id']);
      mysqli_stmt_execute($stmt_del_pass);

      // Delete connecting ticket
      $sql_del_ticket = 'DELETE FROM Ticket WHERE ticket_id = ?';
      $stmt_del_ticket = mysqli_stmt_init($conn);
      mysqli_stmt_prepare($stmt_del_ticket, $sql_del_ticket);
      mysqli_stmt_bind_param($stmt_del_ticket, 'i', $conn_ticket['ticket_id']);
      mysqli_stmt_execute($stmt_del_ticket);
    }

    // Delete main passenger
    $sql_del_main_pass = 'DELETE FROM Passenger_profile WHERE passenger_id = ?';
    $stmt_del_main_pass = mysqli_stmt_init($conn);
    mysqli_stmt_prepare($stmt_del_main_pass, $sql_del_main_pass);
    mysqli_stmt_bind_param($stmt_del_main_pass, 'i', $main_ticket['passenger_id']);
    mysqli_stmt_execute($stmt_del_main_pass);

    // Delete main ticket
    $sql_del_main = 'DELETE FROM Ticket WHERE ticket_id = ?';
    $stmt_del_main = mysqli_stmt_init($conn);
    mysqli_stmt_prepare($stmt_del_main, $sql_del_main);
    mysqli_stmt_bind_param($stmt_del_main, 'i', $main_ticket['ticket_id']);
    mysqli_stmt_execute($stmt_del_main);
  }
}

    // Fetch all user tickets
    $sql = 'SELECT * FROM Ticket WHERE user_id = ?';
    $stmt = mysqli_stmt_init($conn);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['userId']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $tickets = [];
    while ($row = mysqli_fetch_assoc($result)) {
      $tickets[] = $row;
    }

    // Group tickets
    $grouped_tickets = [];
    foreach ($tickets as $ticket) {
      if ($ticket['perant_flight_id'] == 0) {
        $grouped_tickets[$ticket['ticket_id']] = ['main' => $ticket, 'connections' => []];
      }
    }
    foreach ($tickets as $ticket) {
      $parent_id = $ticket['perant_flight_id'];
      if ($parent_id != 0 && isset($grouped_tickets[$parent_id])) {
        $grouped_tickets[$parent_id]['connections'][] = $ticket;
      }
    }

    // Show combined layout for each group
    foreach ($grouped_tickets as $group) {
      show_combined_ticket($group['main'], $group['connections'], $conn);
    }
    ?>
  </div>
</main>

<?php } ?>
<?php subview('footer.php'); ?>

<style>
body {
  background-color: #e0e0e0;
}
</style>
