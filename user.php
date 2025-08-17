<?php
$page_title = "My Account";
require_once 'includes/config.php';
require_once 'includes/function.php';

if (!is_logged_in()) {
    redirect('login.php');
}

// Get user info
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM user_info WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

require_once 'includes/header.php'; 
?>

<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">My Account</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="user.php">Dashboard</a></li>
                    <li class="list-group-item"><a href="cart.php">My Cart</a></li>
                    <li class="list-group-item"><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <h2>Welcome, <?php echo $user['firstname']; ?></h2>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5>Personal Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> <?php echo $user['firstname'] . ' ' . $user['lastname']; ?></p>
                <p><strong>Username:</strong> <?php echo $user['username']; ?></p>
                <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
                <p><strong>Gender:</strong> <?php echo ucfirst($user['gender']); ?></p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5>Recent Orders</h5>
            </div>
            <div class="card-body">
                <p>You have no recent orders.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>