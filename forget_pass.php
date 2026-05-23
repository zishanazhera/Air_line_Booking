<!DOCTYPE html> 
<html lang="en">
 <head> 
  <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1" /> <title>Login Form</title> 
   <style> 
      body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
      .form {
        background-color: #ffffff;
        max-width: 500px;
        margin: 50px auto;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        border-radius: 8px;
        }
    .form div {
      margin-bottom: 15px;
      }
    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }
    input[type="text"],
    input[type="email"] {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }
    button {
      background-color: #28a745;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
    }
    button:hover {
      background-color: #218838;
    }
    h1 {
      text-align: center;
      font-size: 24px;
      font-weight: bold;
      color: #333;
  </style>  
</head>
 <body> 
    <h1>Forget Password</h1>
     <div class="form"> 
      <form action="forget_pass1.php" method="POST">
        <div class="email"> 
          <input type="email" id="email" name="email" placeholder="Email" required /> 
        </div> 
        <button type="submit">Submit</button>
     </form>
    </div> 
  </body> 
</html>

