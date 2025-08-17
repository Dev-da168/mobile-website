<?php
$page_title = "About Us";
require_once 'includes/config.php';
require_once 'includes/header.php'; 
?>


    <div class="col-md-8 mx-auto">
        <h2 class="text-center mb-4">About Our Mobile Store</h2>
        
        <div class="card mb-5">
            <div class="card-body">
                <h4>Our Story</h4>
                <p>Founded in 2023, Mobile Store has quickly become a leading retailer of mobile devices and accessories. 
                We pride ourselves on offering the latest technology at competitive prices with exceptional customer service.</p>
            </div>
        </div>
        
        <div class="card mb-5">
            <div class="card-body">
                <h4>Our Mission</h4>
                <p>To provide customers with access to the best mobile technology, helping them stay connected in an increasingly digital world. 
                We aim to make technology accessible to everyone through fair pricing and expert advice.</p>
            </div>
        </div>
    </div>    
        <div class="content">
                <h2>Why Choose Us?</h2>
        </div>
                <div class="row ">
                    <div class="col-3">
                        <h4>Wide Selection & Latest Models</h4>
                        <p>We offer the newest smartphones and accessories from top brands,
                            all in one place—so you always get the latest technology at your fingertips.</p>
                    </div>

                    <div class="col-3">
                        <h4>Affordable Prices & Great Deals</h4>
                        <p>Enjoy competitive pricing, exclusive discounts, and flexible payment options to make 
                            your dream phone more affordable.</p>
                    </div>

                    <div class="col-3 ">
                        <h4>Trusted Service & Support</h4>
                        <p>Our expert team provides reliable after-sales service, warranty assistance, and technical
                             support to keep you connected with peace of mind.</p>
                    </div>
                </div>
                
 <style>
    .content {
        color: #000000;
        text-align: center;
        width: 100%;
        margin-bottom: 50px;
    }
.row {
        max-width: 2000px;
        justify-content: center;
        
    }
    h4 {
        color: #1158a5;
        text-align: center;
    }
.col-3 p{
        color: #000000;
        text-align: center;
    }
    .col-3  {
        justify-content: center;
        background-color:rgb(233, 236, 240);
        border-radius: 20px;
        padding: 10px;
        margin: 10px;   
    }
    .col-3:hover {
        transform: scale(1.05);
        transition: 0.1s ease;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
   
 </style>           
        
    


<?php require_once 'includes/footer.php'; ?>