<?php
$page_title = "Shopping Cart";
require_once 'includes/config.php';
require_once 'includes/function.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$cart_items = get_cart_items($user_id);

// Handle remove item
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    redirect('cart.php');
}

// Handle update quantities
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $product_id => $quantity) {
        $product_id = intval($product_id);
        $quantity = intval($quantity);
        
        if ($quantity <= 0) {
            $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("ii", $user_id, $product_id);
        } else {
            $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("iii", $quantity, $user_id, $product_id);
        }
        $stmt->execute();
    }
    redirect('cart.php');
}

require_once 'includes/header.php'; 
?>

<h2 class="mb-4">Your Shopping Cart</h2>

<?php if (empty($cart_items)): ?>
    <div class="alert alert-info">Your cart is empty. <a href="products/">Browse products</a></div>
<?php else: ?>
    <form method="post">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $subtotal = 0;
                    foreach ($cart_items as $item): 
                        $total = $item['price'] * $item['quantity'];
                        $subtotal += $total;
                    ?>
                    <tr>
                        <td>
                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" width="50" class="me-2">
                            <?php echo $item['name']; ?>
                        </td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <input type="number" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="form-control" style="width: 70px;">
                        </td>
                        <td>$<?php echo number_format($total, 2); ?></td>
                        <td>
                            <a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm">Remove</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                        <td colspan="2">$<?php echo number_format($subtotal, 2); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="d-flex justify-content-between">
            <a href="products/" class="btn btn-secondary">Continue Shopping</a>
            <div>
                <button type="submit" name="update_cart" class="btn btn-info">Update Cart</button>
                <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
            </div>
        </div>
    </form>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>