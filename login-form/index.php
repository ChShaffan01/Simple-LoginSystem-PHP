<?php require 'include/header.php'?>

   <div class="container-fluid">
    <div style="margin-top: 40px;">
    <h1 style="text-align: center; color: #6A33D3; margin: 0; padding: 0;">Login Form</h1>
    <div style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 6px 6px 10px 0px #6A33D3; max-width: 500px ; margin: auto;" >
    <form action="backend/logic.php" method="POST">
    <div class="form-group">
    <input class="form-control" type="text" placeholder="Enter username" name="username">
    </div>
    <div class="form-group">
    <input class="form-control" type="email" placeholder="Enter email" name="email">
    </div>
    <div class="form-group">
    <input class="form-control" type="password" placeholder="Enter password" name="password">
    </div>

    
    <div class="form-group">
        <button class="btn btn-success btn-lg" type="submit" name="submit">Login</button>
    </div>
</form>
</div>
</div>
</div>
    

<?php require 'include/footer.php'?>