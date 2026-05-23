<?php include_once 'helpers/helper.php'; ?>
<?php subview('header.php'); ?>
<?php
$connecting_flights = [];
if (isset($_COOKIE['connecting_flights'])) {
    $connecting_flights = json_decode($_COOKIE['connecting_flights'], true);
}
?>
<link rel="stylesheet" href="assets/css/form.css">
<style>
.main-col {
    padding: 30px;
    background-color: whitesmoke;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);  
    margin-top: 50px;   
}
.pass-form {
    background-color: white;
    border: 5px dotted #607d8b;
    padding: 20px;
    margin-top: 30px;
}

body {
  background: #bdc3c7;  /* fallback for old browsers */
  background: -webkit-linear-gradient(to right, #2c3e50, #bdc3c7);  /* Chrome 10-25, Safari 5.1-6 */
  background: linear-gradient(to right, #2C3E50, #00BFFF);
  font-family: 'Assistant', sans-serif;
  margin: 0;
  padding: 0;
}
@font-face {
  font-family: 'product sans';
  src: url('assets/css/Product Sans Bold.ttf');
  }
  h1 {
    font-size: 42px !important;
    margin-bottom: 20px;  
    font-family :'product sans' !important;
    font-weight: bolder;
  }
  input {
    border :0px !important;
    border-bottom: 2px solid #424242 !important;
    color :#424242 !important;
    border-radius: 0px !important;
    font-weight: bold !important;   
    margin-bottom: 10px;
  }
  label {
    color : #828282 !important;
    font-size: 19px;
  }  
@media screen and (max-width: 900px){
    body {
  background: #bdc3c7;  /* fallback for old browsers */
  background: -webkit-linear-gradient(to right, #2c3e50, #bdc3c7);  /* Chrome 10-25, Safari 5.1-6 */
  background: linear-gradient(to right, #2c3e50, #bdc3c7); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */

}
.main-col {
  padding: 30px;
  background-color: #ffffff;
  border-radius: 10px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
  margin-top: 60px;
  border-left: 6px solid #00BFFF;
}

.pass-form {
  background-color: #E0F7FA;
  border: 3px dashed #00BFFF;
  padding: 20px;
  border-radius: 8px;
  margin-top: 30px;
  transition: all 0.3s ease-in-out;
}
.pass-form:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
}

h1 {
  font-family: 'product sans', sans-serif;
  font-size: 40px;
  color: #2C3E50;
  font-weight: 700;
  text-align: center;
  margin-bottom: 20px;
}

label {
  color: #7F8C8D;
  font-size: 16px;
  font-weight: 500;
}

input {
  border: none;
  border-bottom: 2px solid #00BFFF;
  background: transparent;
  color: #2C3E50;
  font-weight: bold;
  padding: 8px;
  width: 100%;
  margin-bottom: 15px;
  transition: border-color 0.3s;
}
input:focus {
  outline: none;
  border-bottom: 2px solid #2C3E50;
}

.btn-success {
  background-color: #00BFFF;
  border: none;
  padding: 12px 30px;
  font-size: 1.2rem;
  font-weight: 600;
  color: white;
  border-radius: 50px;
  transition: background-color 0.3s ease;
}
.btn-success:hover {
  background-color: #008CBA;
}

}
</style>
<?php
    if(isset($_GET['error'])) {
        if($_GET['error'] === 'invdate') {
          echo '<script>alert("Invalid date of birth")</script>';
      } else if($_GET['error'] === 'moblen') {
          echo '<script>alert("Invalid contact info")</script>';
      } else if($_GET['error'] === 'sqlerror') {
          echo"<script>alert('Database error')</script>";
      }
    }
    ?>
<?php if(isset($_SESSION['userId']) && isset($_POST['book_but'])) {   
    $flight_id = $_POST['flight_id'];
    $passengers = $_POST['passengers']; 
    $price = $_POST['price'];
    $class = $_POST['class'];
    $type = $_POST['type'];
    $ret_date = $_POST['ret_date'];
    $source=$_POST['source'];
    //echo"<pre>";print_r($_POST);die();
    $destination=$_POST['destination'];
    $stopover=$_POST['stopover'];
    // $total_price=$_POST['total_price'];
    $index = null;
    $conn=null;
    if (!is_array($flight_id)) {
        $flight_id = [$flight_id];
    }
    $connecting_flights = count($flight_id) > 1 ? true : false;
?>    
<main>        
    <div class="container mb-5">
    <div class="col-md-12 main-col">
        <h1 class="text-center text-secondary">PASSENGER DETAILS</h1>  
        <form action="includes/pass_detail.inc.php" method="POST">
  <input type="hidden" name="type" value="<?= $type ?>">
  <input type="hidden" name="class" value="<?= $class ?>">
  <input type="hidden" name="passengers" value="<?= $passengers ?>">
  <input type="hidden" name="ret_date" value="<?= $ret_date ?>">
    <?php if (empty($connecting_flights)){ ?>
      <input type="hidden" name="flight_id"value="<?= $flight_id ?>">
      <input type="hidden" name="price" value="<?= $price ?>">   
    <?php }else{
        $total_price=0;
         //foreach ($flight_id as $conn){
          //$total_price = $conn['price']?? 0;
          ?>
          <input type="hidden" name="flight_type" value="connecting">
          <input type="hidden" name="price" value="<?= $price ?>">
         <?php //} 
        // foreach ($flight_id as $index => $conn) {
         //echo "<pre>"; var_dump($flight_id); die();
        ?>
            <input type="hidden" name="flight_id[]" value="<?= $flight_id[0] ?>">
            <input type="hidden" name="flight_id[]" value="<?= $flight_id[1] ?>">

          <input type="hidden" name="route1" value="<?= $source ?> - <?= $stopover ?>">
          <input type="hidden" name="route2" value="<?= $stopover ?> - <?= $destination ?>">
      

          <div style="margin-bottom: 15px; padding: 10px; background-color: #f4f4f4;">
            <strong>Connection <?= $index + 1 ?></strong><br>
            Route: <?= $source ?> ➝ <?= $stopover ?> ➝ <?= $destination ?><br>
            Total Price: $<?= $price ?>
          </div>
    <?php } ?>
</div>
    </div>
        <?php for($i=1;$i<=$passengers;$i++) {
        echo'<div class="pass-form">  
            <div class="form-row">
                <div class="col-md">
                    <div class="input-group">
                        <label for="firstname'.$i.'">Firstname</label>
                        <input type="text" name="firstname[]" id="firstname'.$i.'" class="pl-0 pr-0" 
                            required style="width: 100%;">
                    </div>
                </div>
                <div class="col-md">
                    <div class="input-group">
                        <label for="midname'.$i.'">Middlename</label>
                        <input type="text" name="midname[]" id="midname'.$i.'" class="pl-0 pr-0"
                            required style="width: 100%;">
                    </div>
                </div>

                <div class="col-md">
                    <div class="input-group">
                        <label for="lastname'.$i.'">Lastname</label>
                        <input type="text" name="lastname[]" id="lastname'.$i.'" class="pl-0 pr-0"
                             required style="width: 100%;">
                    </div>
                </div>
            </div>
            <div class="form-row">
                <div class="col-md">
                    <div class="input-group">
                        <label for="mobile'.$i.'">Contact No</label>
                        <input type="number" name="mobile[]" min="0" id="mobile'.$i.'" 
                            required>
                    </div>
                </div>
                <div class="col-md">
                    <div class="form-group mt-3"> 
                        <label for="dob">DOB</label>
                        <input id="date" name="date[]" type="date"
                             required>
                    </div>
                </div>
            </div>
            </div>'; }  ?>    
            <div class="col text-center">
                <button name="pass_but" type="submit" 
                class="btn btn-success mt-4">
                <div style="font-size: 1.5rem;">
                <i class="fa fa-lg fa-arrow-right"></i> Proceed  
                </div>
                </button>
            </div>         
        </form>              
    </div>
    </div>

    <?php subview('footer.php'); ?> 
<script>
$(document).ready(function(){
  $('.input-group input').focus(function(){
    me = $(this) ;
    $("label[for='"+me.attr('id')+"']").addClass("animate-label");
  }) ;
  $('.input-group input').blur(function(){
    me = $(this) ;
    if ( me.val() == ""){
      $("label[for='"+me.attr('id')+"']").removeClass("animate-label");
    }
  }) ;
});
</script>
</main>
<?php } ?>
