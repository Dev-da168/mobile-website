<?php
$page_title = "Login";
require_once 'includes/config.php';
require_once 'includes/function.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = sanitize($_POST['password']);
    
    if (login_user($username, $password)) {
        redirect('index.php');
    } else {
        $error = "Invalid username or password";
    }
}

require_once 'includes/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="text-center mb-4">Login</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="post" class="row justify-content-center">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">Login</button>
        </div>
    </div>
</form>
            
        
        <div class="mt-3 text-center">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
</div>
<style>
    .form-control {
        width: 100%;
        border-radius: 0.5rem;
        border: 1px solidrgb(198, 203, 209);
        justify-content: center;
    }
</style>
<?php require_once 'includes/footer.php'; ?>