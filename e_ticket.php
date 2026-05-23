<?php include_once 'helpers/helper.php'; ?>
<?php subview('header.php'); ?>
<link rel="preconnect" href="https://fonts.gstatic.com">
<style>
nav {
    display: none !important;
}

@font-face {
  font-family: 'product sans';
  src: url('assets/css/Product Sans Bold.ttf');
}
h2.brand {
    /* font-style: italic; */
    font-size: 27px !important;
}
.vl {
  border-left: 6px solid #424242;
  height: 400px;
}
.text-light2 {
    color: #d9d9d9;
}
h3 {
    /* font-weight: lighter !important; */
    font-size: 21px !important;
    margin-bottom: 20px;  
    font-family: Tahoma, sans-serif;
    font-weight: lighter;
}
p.head {
    text-transform: uppercase;
    font-family: arial;
    font-size: 17px;
    margin-bottom: 10px ;
    color: grey;  
}
p.txt {
    text-transform: uppercase;
    font-family: arial;
    font-size: 25px;
    font-weight: bolder;
}
.bord {
    border: 2px solid lightgray;
    /* border-left: 0px !important; */
}
.out {
    /* box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);   */
    background-color: white;
    padding-left: 25px;
    padding-right: 0px;
    padding-top: 20px;
    border: 2px solid lightgray;
    border-top-left-radius: 25px;
    border-bottom-left-radius: 25px;
}
h2 {
    font-weight: lighter !important;
    font-size: 35px !important;
    margin-bottom: 20px;  
    font-family :'product sans' !important;
    font-weight: bolder;
}
h1 {
    font-weight: lighter !important;
    font-size: 45px !important;
    margin-bottom: 20px;  
    font-family :'product sans' !important;
    font-weight: bolder;
  }
</style>
<main>
  <?php if(isset($_SESSION['userId'])) {   
    require 'helpers/init_conn_db.php';   ?>     
    <div class="container mb-5"> 
    <!-- <h1 class="text-center text-light mt-4 mb-4">E-TICKETS</h1> -->

      <?php 
    if(isset($_POST['print_but'])) {
  $ticket_id = $_POST['ticket_id'];      
  $stmt = mysqli_stmt_init($conn);
  $sql = 'SELECT * FROM Ticket WHERE ticket_id=?';
  if(mysqli_stmt_prepare($stmt, $sql)) {
    mysqli_stmt_bind_param($stmt, 'i', $ticket_id);            
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($main_ticket = mysqli_fetch_assoc($result)) {

      // Get connecting tickets
      $conn_tickets = [];
      $sql_conn = 'SELECT * FROM Ticket WHERE perant_flight_id=?';
      $stmt_conn = mysqli_stmt_init($conn);
      if (mysqli_stmt_prepare($stmt_conn, $sql_conn)) {
        mysqli_stmt_bind_param($stmt_conn, 'i', $main_ticket['ticket_id']);
        mysqli_stmt_execute($stmt_conn);
        $result_conn = mysqli_stmt_get_result($stmt_conn);
        while ($row_conn = mysqli_fetch_assoc($result_conn)) {
          $conn_tickets[] = $row_conn;
        }
      }

      // All tickets (main + connecting)
      $tickets_all = array_merge([$main_ticket], $conn_tickets);
      $flight_segments = [];

      foreach ($tickets_all as $ticket) {
        // Passenger
        $pass_sql = 'SELECT * FROM Passenger_profile WHERE passenger_id=?';
        $stmt_pass = mysqli_stmt_init($conn);
        mysqli_stmt_prepare($stmt_pass, $pass_sql);
        mysqli_stmt_bind_param($stmt_pass, 'i', $ticket['passenger_id']);
        mysqli_stmt_execute($stmt_pass);
        $res_pass = mysqli_stmt_get_result($stmt_pass);
        $passenger = mysqli_fetch_assoc($res_pass);

        // Flight
        $sql_flight = 'SELECT * FROM Flight WHERE flight_id=?';
        $stmt_f = mysqli_stmt_init($conn);
        mysqli_stmt_prepare($stmt_f, $sql_flight);
        mysqli_stmt_bind_param($stmt_f, 'i', $ticket['flight_id']);
        mysqli_stmt_execute($stmt_f);
        $res_f = mysqli_stmt_get_result($stmt_f);
        $flight = mysqli_fetch_assoc($res_f);

        $flight_segments[] = [
          'ticket' => $ticket,
          'flight' => $flight,
          'passenger' => $passenger
        ];
      }

      $class_txt = $main_ticket['class'] === 'E' ? 'ECONOMY' : 'BUSINESS';

      echo '<div class="row mb-5">                                                         
        <div class="col-9 out">
          <div class="row">                                                     
            <div class="col">
              <h2 class="text-secondary mb-0 brand">Online Flight Booking</h2> 
            </div>
            <div class="col text-right">
              <h2 class="mb-0">'.$class_txt.' CLASS</h2>
            </div>
          </div>
          <hr>';

      foreach ($flight_segments as $segment) {
        $flight = $segment['flight'];
        $ticket = $segment['ticket'];

        $date_dep = substr($flight['departure'], 0, 10);
        $time_dep = substr($flight['departure'], 10, 6);
        $date_arr = substr($flight['arrivale'], 0, 10);
        $time_arr = substr($flight['arrivale'], 10, 6);

        echo '
          <div class="row mb-3">  
            <div class="col-4">
              <p class="head">Airline</p>
              <p class="txt">'.$flight['airline'].'</p>
            </div>            
            <div class="col-4">
              <p class="head">From</p>
              <p class="txt">'.$flight['source'].'</p>
            </div>
            <div class="col-4">
              <p class="head">To</p>
              <p class="txt">'.$flight['Destination'].'</p>                
            </div>
          </div>
          <div class="row">
            <div class="col-3">
              <p class="head">Departure</p>
              <p class="txt mb-1">'.$date_dep.'</p>
              <p class="h1 font-weight-bold mb-3">'.$time_dep.'</p>  
            </div>            
            <div class="col-3">
              <p class="head">Arrival</p>
              <p class="txt mb-1">'.$date_arr.'</p>
              <p class="h1 font-weight-bold mb-3">'.$time_arr.'</p>  
            </div>
            <div class="col-3">
              <p class="head">Gate</p>
              <p class="txt">A22</p>
            </div>            
            <div class="col-3">
              <p class="head">Seat</p>
              <p class="txt">'.$ticket['seat_no'].'</p>
            </div>                
          </div>
          <hr>';
      }

      // Use passenger name from first segment
      $passenger = $flight_segments[0]['passenger'];
      echo '
          <div class="row mb-3">
            <div class="col-8">
              <p class="head">Passenger</p>
              <p class="h5 text-uppercase">'.$passenger['f_name'].' '.$passenger['m_name'].' '.$passenger['l_name'].'</p>                              
            </div>
            <div class="col-4">
              <p class="head">Board Time</p>
              <p class="txt">12:45</p>
            </div> 
          </div>
        </div>

        <div class="col-3 bord pl-0" style="background-color:#376b8d;
          padding:20px; border-top-right-radius: 25px; border-bottom-right-radius: 25px;">
          <div class="row">  
            <div class="col">                                    
              <h2 class="text-light text-center brand">Online Flight Booking</h2> 
            </div>                                      
          </div>                             
          <div class="row justify-content-center">
            <div class="col-12">                                    
              <img src="assets/images/airtic.png" class="mx-auto d-block"
              height="180px" width="200px" alt="">
            </div>                                
          </div>
          <div class="row">
            <h3 class="text-light2 text-center mt-2 mb-0">
              &nbsp Thank you for choosing us. <br><br>
              Please be at the gate at boarding time
            </h3>    
          </div>                            
        </div>                                                 
      </div>';
    }
  }
}
   ?> 

    </div>
  </main>
  <?php } ?>
  <?php subview('footer.php'); ?> 
  <script>
  window.print();
  </script>

