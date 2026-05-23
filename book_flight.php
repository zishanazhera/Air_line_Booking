<?php include_once 'helpers/helper.php'; ?>
<?php subview('header.php'); 
require 'helpers/init_conn_db.php';                      
?>  
<link href="https://fonts.googleapis.com/css2?family=Assistant:wght@200&display=swap" rel="stylesheet">
<style>
table {
  background-color: white;
}
@font-face {
  font-family: 'product sans';
  src: url('assets/css/Product Sans Bold.ttf');
}
h1{
    font-family :'product sans' !important;
  color:#424242 ;
  font-size:40px !important;
  margin-top:20px;
  text-align:center;
}
body {
  background-color: #F8F9FA; 
}
header, nav {
  background-color: #2C3E50;
}
.hero-section, .landing {
  background: linear-gradient(to bottom right, #00BFFF, #E6F7FF); 
}
.btn-info {
  background-color: #00BFFF;
  border: none;
  color: white;
}
.btn-info:hover {
  background-color: #009ACD;
}

.btn-success {
  background-color: #2ECC71;
  border: none;
}
.btn-success:hover {
  background-color: #27AE60;
}

table {
  background-color: white;
  border: 1px solid #DCE3EA;
}

td, th {
  color: #333333; 
}

th {
  font-size: 22px;
  /* font-family: 'Courier New', Courier, monospace; */
}
td {
  margin-top: 10px !important;
  font-size: 16px;
  font-weight: bold;
  /* color: #3931af; */
  color: #424242;
}
</style>
    <main>
        <?php if(isset($_POST['search_but'])) { 
            $dep_date = $_POST['dep_date'];
            if(isset($_POST['ret_date']))
            {
            $ret_date = $_POST['ret_date']; 
            }
            else
            {
              $ret_date=null;
            } 
            $dep_city = $_POST['dep_city'];  
            $arr_city = $_POST['arr_city'];     
            $type = $_POST['type'];
            $f_class = $_POST['f_class'];
            $passengers = $_POST['passengers'];
            if($dep_city === $arr_city)
            {
              header('Location: index.php?error=sameval');
              exit();    
            }
            if($dep_city === '0')
             {
              header('Location: index.php?error=seldep');
              exit(); 
            }
            if($arr_city === '0') 
            {
              header('Location: index.php?error=selarr');
              exit();              
            }
            ?>
          <div class="container-md mt-2">
            <h1 class="display-4 text-center text-light"
              >FLIGHTS FROM: <br> <?php echo $dep_city; ?> 
                 to <?php echo $arr_city; ?> </h1>
            <table class="table table-striped table-bordered table-hover">
              <thead>
                <tr class="text-center">
                  <th scope="col">Airline</th>
                  <th scope="col">Departure</th>
                  <th scope="col">Arrival</th>
                  <th scope="col">Status</th>
                  <th scope="col">Fare</th>
                  <th scope="col">Buy</th>
                </tr>
              </thead>
              <tbody><div class='card'>
                <?php
                $sql = 'SELECT * FROM Flight WHERE source=? AND Destination =? AND 
                    DATE(departure)=? ORDER BY Price';
                $stmt = mysqli_stmt_init($conn);
                
                if(!mysqli_stmt_prepare($stmt,$sql))
                {
                  die("SQL error".mysqli_error($conn));
                }               
                mysqli_stmt_bind_param($stmt,'sss',$dep_city,$arr_city,$dep_date);
                mysqli_stmt_execute($stmt);

                //echo"<pre>";print_r();die();
                $result = mysqli_stmt_get_result($stmt);
                // echo"<pre>";print_r($result);die();
                 $sql_connecting = "SELECT F1.flight_id AS flight1_id, F1.source AS source, F1.destination AS stopover, F1.departure AS dep1, F1.arrivale AS arr1, F1.airline AS airline1, F1.Price AS price1, F1.status AS status1,F2.flight_id AS flight2_id, F2.destination AS final_dest, F2.departure AS dep2, F2.arrivale AS arr2, F2.airline AS airline2, F2.Price AS price2, F2.status AS status2 FROM Flight F1 JOIN Flight F2 ON F1.destination = F2.source AND DATE(F1.departure) = DATE(F2.departure) AND TIME(F2.departure) > TIME(F1.arrivale)WHERE F1.source = ? AND F2.destination = ? AND DATE(F1.departure) = ? ORDER BY (F1.Price + F2.Price) ASC";
  //echo"<pre>";print_r($sql_connecting);die();
  $stmt2 = mysqli_stmt_init($conn);
  mysqli_stmt_prepare($stmt2, $sql_connecting);
  mysqli_stmt_bind_param($stmt2, 'sss', $dep_city, $arr_city, $dep_date);
  mysqli_stmt_execute($stmt2);
  $result2 = mysqli_stmt_get_result($stmt2);
 
                
              if(mysqli_num_rows($result2) > 0) {
   $flight_arr=[];               
  while ($row = mysqli_fetch_assoc($result2)) {
    if (count($flight_arr) > 0) {
    $json_flights = json_encode($flight_arr);
    setcookie('connecting_flights', $json_flights, time() + 3600, '/');
    }
    $total_price = ($row['price1'] + $row['price2']) * $passengers;
    if($type === 'round') $total_price *= 2;
    if($f_class == 'B') $total_price += 0.5 * $total_price;

    echo "
    <tr class='text-center'>
      <td>".$row['airline1']." <br> ".$row['airline2']."</td>
      <td>".$row['dep1']." <br> ".$row['dep2']."</td>
      <td>".$row['arr1']." <br> ".$row['arr2']."</td>
      <td>
        <div class='alert alert-warning text-center mb-0 pt-1 pb-1' role='alert'>
          Connecting via ".$row['stopover']."
        </div>
      </td>
      <td>$ ".$total_price."</td>
    ";

    if(isset($_SESSION['userId']) && $row['status1'] === '' && $row['status2'] === '') {
     //echo"<pre>";print_r($row);die();
      echo "
      <td>
        <form action='pass_form.php' method='post'>
          <input type='hidden' name='flight_id[]' value='".$row['flight1_id']."'>
          <input type='hidden' name='flight_id[]' value='".$row['flight2_id']."'>
          <input type='hidden' name='type' value='".$type."'>
          <input type='hidden' name='source' value='".$row['source']."'>
          <input type='hidden' name='destination' value='".$row['final_dest']."'>
          <input type='hidden' name='stopover' value='".$row['stopover']."'>
          <input type='hidden' name='passengers' value='".$passengers."'>
          <input type='hidden' name='price' value='".$total_price."'>
          <input type='hidden' name='ret_date' value='".$ret_date."'>
          <input type='hidden' name='class' value='".$f_class."'>
          <button type='submit' name='book_but' class='btn btn-info mt-0'>
            <i class='fa fa-random'></i> Book
          </button>
        </form>
      </td>";
     // echo"<pre>";print_r($row);die();
       $flight_arr[]=$row;
        //echo"<pre>";print_r($flight_arr);die();      
    } else {
      echo "<td>Login to continue</td>";
    }
    echo "</tr>";
    }

 }
else{
  //die('23445');
  $sql2 = 'SELECT *FROM flight WHERE source = ? AND destination = ? AND departure > ? ORDER BY departure ASC LIMIT 5';
                $stmt3 = mysqli_stmt_init($conn);
                //echo"<pre>";print_r(stmt3);die();
                if(!mysqli_stmt_prepare($stmt3,$sql2))
                {
                  die("SQL error".mysqli_error($conn));
                }               
                mysqli_stmt_bind_param($stmt3,'sss',$dep_city,$arr_city,$dep_date);
                mysqli_stmt_execute($stmt3);

                //echo"<pre>";print_r(result);die();
                $result3 = mysqli_stmt_get_result($stmt3);
                //echo"<pre>";print_r(result3);die();
                //echo"<pre>";print_r($result);die();
                if(mysqli_num_rows($result3)>0){
                while ($row = mysqli_fetch_assoc($result3)) {
                  $price = (int)$row['Price']*(int)$passengers;
                  if($type === 'round') {
                    $price = $price*2;
                  }
                  if($f_class == 'B') {
                      $price += 0.5*$price;
                  }
                  if($row['status'] === '') {
                      $status = "Not yet Departed";
                      $alert = 'alert-primary';
                  } else if($row['status'] === 'dep') {
                      $status = "Departed";
                      $alert = 'alert-info';
                  } else if($row['status'] === 'issue') {
                      $status = "Delayed";
                      $alert = 'alert-danger';
                  } else if($row['status'] === 'arr') {
                      $status = "Arrived";
                      $alert = 'alert-success';
                  }                   
                  echo "
                  <tr class='text-center'>                  
                    <td>".$row['airline']."</td>
                    <td>".$row['departure']."</td>
                    <td>".$row['arrivale']."</td>
                    <td>
                      <div>
                          <div class='alert ".$alert." text-center mb-0 pt-1 pb-1' 
                              role='alert'>
                              ".$status."
                          </div>
                      </div>  
                    </td>                   
                    <td>$ ".$price."</td>
                    ";
                  if(isset($_SESSION['userId']) && $row['status'] === '') {   
                    echo " <td>
                    <form action='pass_form.php' method='post'>
                    <input name='flight_id' type='hidden' value=".$row['flight_id'].">
                      <input name='type' type='hidden' value=".$type.">
                      <input name='passengers' type='hidden' value=".$passengers.">
                      <input name='price' type='hidden' value=".$price.">
                      <input name='ret_date' type='hidden' value=".$ret_date.">
                      <input name='class' type='hidden' value=".$f_class.">
                      <button name='book_but' type='submit' 
                      class='btn btn-success mt-0'>
                      <div style=''>
                      <i class='fa fa-lg fa-check'></i>  
                      </div>
                    </button>
                    </form>
                    </td>                                                       
                    "; 
                  } elseif (isset($_SESSION['userId']) && $row['status'] === 'dep') {
          echo "<td>Not Available</td>";
          } else {
                    echo "<td>Login to continue</td>";
                  }
                  echo '</tr> ';                 
                }
}
}                 
 /* $sql_connecting2 = "
SELECT 
    f1.flight_id AS flight1_id,
    f1.source AS source,
    f1.destination AS stopover,
    f1.departure AS dep1,
    f1.arrival AS arr1,
    f1.airline AS airline1,
    f1.Price AS price1,
    f1.status AS status1,
    f2.flight_id AS flight2_id,
    f2.destination AS final_dest,
    f2.departure AS dep2,
    f2.arrival AS arr2,
    f2.airline AS airline2,
    f2.Price AS price2,
    f2.status AS status2
FROM flight f1
JOIN flight f2 ON f1.destination = f2.source
    AND DATE(f1.departure) = DATE(f2.departure)
    AND TIME(f2.departure) > TIME(f1.arrival)
WHERE f1.source = ?
    AND f2.destination = ?
    AND DATE(f1.departure) > ?
ORDER BY DATE(f1.departure), (f1.Price + f2.Price)
LIMIT 5
";

  $stmt4 = mysqli_stmt_init($conn);
  mysqli_stmt_prepare($stmt4,$sql_connecting2);
  mysqli_stmt_bind_param($stmt4,'sss',$dep_city,$arr_city, $dep_date);
  mysqli_stmt_execute($stmt4);
  $result4 = mysqli_stmt_get_result($stmt4);
  //echo"<pre>";print_r(result4);die();
  $flight_arr2=[];               
  
  while ($row = mysqli_fetch_assoc($result4)) {
    $total_price = ($row['price1'] + $row['price2']) * $passengers;
    if($type === 'round') $total_price *= 2;
    if($f_class == 'B') $total_price += 0.5 * $total_price;

    echo "
    <tr class='text-center'>
      <td>".$row['airline1']." <br> ".$row['airline2']."</td>
      <td>".$row['dep1']." <br> ".$row['dep2']."</td>
      <td>".$row['arr1']." <br> ".$row['arr2']."</td>
      <td>
        <div class='alert alert-warning text-center mb-0 pt-1 pb-1' role='alert'>
          Connecting via ".$row['stopover']."
        </div>
      </td>
      <td>$ ".$total_price."</td>
    ";

    if(isset($_SESSION['userId']) && $row['status1'] === '' && $row['status2'] === '') {
      echo "
      <td>
        <form action='pass_form.php' method='post'>
          <input type='hidden' name='flight_id_1' value='".$row['flight1_id']."'>
          <input type='hidden' name='flight_id_2' value='".$row['flight2_id']."'>
          <input type='hidden' name='type' value='".$type."'>
          <input type='hidden' name='passengers' value='".$passengers."'>
          <input type='hidden' name='price' value='".$total_price."'>
          <input type='hidden' name='ret_date' value='".$ret_date."'>
          <input type='hidden' name='class' value='".$f_class."'>
          <button type='submit' name='book_but' class='btn btn-info mt-0'>
            <i class='fa fa-random'></i> Book
          </button>
        </form>
      </td>";
       $flight_arr[]=$row;
                 
    } else {
      echo "<td>Login to continue</td>";
    }
    echo "</tr>";
  }
}
if (count($flight_arr2) > 0) {
    $json_flights2 = json_encode($flight_arr2);
    setcookie('connecting_Flights', $json_flights2, time() + 3600, '/');
    }

          while ($row = mysqli_fetch_assoc($result)) {
                  $price = (int)$row['Price']*(int)$passengers;
                  if($type === 'round') {
                    $price = $price*2;
                  }
                  if($f_class == 'B') {
                      $price += 0.5*$price;
                  }
                  if($row['status'] === '') {
                      $status = "Not yet Departed";
                      $alert = 'alert-primary';
                  } else if($row['status'] === 'dep') {
                      $status = "Departed";
                      $alert = 'alert-info';
                  } else if($row['status'] === 'issue') {
                      $status = "Delayed";
                      $alert = 'alert-danger';
                  } else if($row['status'] === 'arr') {
                      $status = "Arrived";
                      $alert = 'alert-success';
                  }                   
                  echo "
                  <tr class='text-center'>                  
                    <td>".$row['airline']."</td>
                    <td>".$row['departure']."</td>
                    <td>".$row['arrivale']."</td>
                    <td>
                      <div>
                          <div class='alert ".$alert." text-center mb-0 pt-1 pb-1' 
                              role='alert'>
                              ".$status."
                          </div>
                      </div>  
                    </td>                   
                    <td>$ ".$price."</td>
                    ";
                  if(isset($_SESSION['userId']) && $row['status'] === '') {   
                    echo " <td>
                    <form action='pass_form.php' method='post'>
                    <input name='flight_id' type='hidden' value=".$row['flight_id'].">
                      <input name='type' type='hidden' value=".$type.">
                      <input name='passengers' type='hidden' value=".$passengers.">
                      <input name='price' type='hidden' value=".$price.">
                      <input name='ret_date' type='hidden' value=".$ret_date.">
                      <input name='class' type='hidden' value=".$f_class.">
                      <button name='book_but' type='submit' 
                      class='btn btn-success mt-0'>
                      <div style=''>
                      <i class='fa fa-lg fa-check'></i>  
                      </div>
                    </button>
                    </form>
                    </td>                                                       
                    "; 
                  } elseif (isset($_SESSION['userId']) && $row['status'] === 'dep') {
          echo "<td>Not Available</td>";
          } else {
                    echo "<td>Login to continue</td>";
                  }
                  echo '</tr> ';                 
                }
*/
              
                ?>

              </tbody>
            </table>

          </div>
        <?php }?>

    </main>
    <?php subview('footer.php'); ?> 
    <footer style="
        position: absolute;
      bottom: 0;
      width: 100%;
      height: 2.5rem;  
    ">
  <em><h5 class="text-light text-center p-0 brand mt-2">
        <img src="assets/images/airtic.png" 
          height="40px" width="40px" alt="">        
      Online Flight Booking</h5></em>
</footer>