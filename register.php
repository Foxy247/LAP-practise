<?php

require_once 'Templates/header.php';
use Middleware\IsUser;

if(IsUser::handle()) {
    header('Location: index.php');
    exit;
}

$errors = []; 

if(isset($_POST['register'])) {
    $result = AuthController::register($_POST);
    
}
?>

<form>
<div class="mb-3">
    <label for="first_name" class="form-label">First Name</label>
    <input type="text" class="form-control" id="first_name">
  </div>
  
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1">
  </div>
  
  <button type="submit" class="btn btn-primary">Submit</button>
</form>



<?php
require_once 'Templates/footer.php';
?>