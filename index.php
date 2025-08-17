<?php 
$page_title = "Home";
require_once 'includes/config.php';
require_once 'includes/function.php';
require_once 'includes/header.php'; 
?>

<div class="hero-section mb-5">
    <div class="hero-content text-center">
        <h1 class="display-2 font-weight-bold">Welcome to Mobile Store</h1>
        <p class="lead">Discover the latest smartphones with the best prices</p>
        <a href="#" class="btn custom-btn">Shop Now</a>
        
    </div>
</div>

<h2 class="d-flex justify-content-center ">Featured Products</h2>
<div class="row justify-content-center">
    <?php 
    $products = get_products(3);
    foreach ($products as $product): 
    ?>
    <div class="col-md-3 mb-5">
        <div class="card h-100">
            <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
            <div class="card-body">
                <h5 class="card-title"><?php echo $product['name']; ?></h5>
                <p class="card-text">$<?php echo $product['price']; ?></p>
                <a href="products/product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View Details</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>


<div class="row justify-content-center">
    <?php  
    $products = get_products(3);
    foreach ($products as $product): 
    ?>
    <div class="col-md-3 mb-5 justify-content-center">
        <div class="card h-100 ">
        <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
            <div class="card-body">
                <h5 class="card-title"><?php echo $product['name']; ?></h5>
                <p class="card-text">$<?php echo $product['price']; ?></p>
                <a href="products/product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View Details</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
<style>
    .custom-btn{
    background-color: #1158a5;
    color: white;
    padding: 15px 30px;
    border-radius: 50px;
    text-decoration: none;
    
    }
    .custom-btn:hover {
        background-color: #0d4a8b;
        color: white;
        font-weight: bold;
    }
    h2{
        margin-bottom: 30px;
    }
    
    .col-md-3 {
    transition: transform 0.5s, box-shadow 0.5s;
}
 .col-md-3:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 15px rgba(0,0,0,0.3);
}
.card:hover {
    border-color: #ffffff;
    border-radius: 10px;
}
</style>