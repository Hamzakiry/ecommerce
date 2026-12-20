<?php
global $pdo;
require_once __DIR__.'/../catalog.php';
require_once __DIR__.'/../csrf.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$statement = $pdo->prepare("SELECT * FROM products WHERE id=?");
$statement->execute([$id ?: 0]);
$product = $statement->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    http_response_code(404);
    exit('Product unavailable. <a href="/products">Back to shop</a>');
}
$images = catalogImages($product['images']);
if (isset($_POST['cart'])) {
    if (!CSRF::validateToken($_POST['token'] ?? null)) {
        http_response_code(403);
        exit('Refresh the product page and try again.');
    }
    $quantity = filter_var($_POST['quantity'] ?? null,FILTER_VALIDATE_INT,
        ['options'=>['min_range'=>1,'max_range'=>99]]);
    if (!$quantity) {
        http_response_code(422);
        exit('Choose a quantity between 1 and 99.');
    }
    $_SESSION['cart'][$id] = [
        'id'=>$id,'title'=>$product['title'],'price'=>$product['price'],
        'description'=>$product['description'],'category'=>$product['category'],
        'quantity'=>$quantity,'image'=>$images[0]
    ];
    header('Location: /item?id='.$id,true,303);
    exit;
}
$inCart = isset($_SESSION['cart'][$id]);
$relatedItems = relatedProducts($pdo,$product);
if (!defined('SHOP_PREVIEW')) require __DIR__.'/header.php';
$item = [$product];
?>
<section class="single-product">
    <div class="container">
        <div class="row">
			<div class="col-md-6">
				<ol class="breadcrumb">
					<li><a href="/">Home</a></li>
					<li><a href="/products">Shop</a></li>
					<li class="active"><?= htmlspecialchars($item[0]['category']); ?></li>
				</ol>
			</div>
		</div>
        <div class="row mt-20">
            <div class="col-md-5">
                <div class="single-product-slider">
                    <div id='carousel-custom' class='carousel slide' data-ride='carousel'>
                        <div class='carousel-outer'>
                            <!-- me art lab slider -->
                            <div class='carousel-inner '>
                                <?php if(count($images) > 1): ?>
                                    <div class='item active'>
                                        <img src='<?= htmlspecialchars($images[0]) ?>' alt='' data-zoom-image="<?= htmlspecialchars($images[0]) ?>" />
                                    </div>
                                    <?php 
                                        foreach($images as $key=>$image){
                                            if($key == 0) {
                                                continue;
                                            }
                                          echo "<div class='item'>";
                                          echo "<img src='" . htmlspecialchars($image) . "' alt='' data-zoom-image='" . htmlspecialchars($image) . "' />";
                                          echo "</div>";
                                        }
                                    ?>
                                <?php else: ?>
                                    <div class='item active'>
                                        <img src='<?= htmlspecialchars($images[0]) ?>' alt='' data-zoom-image="<?= htmlspecialchars($images[0]) ?>" />
                                    </div>  
                                <?php endif ?>

                                
                            </div>
                            
                            <!-- sag sol -->
                            <a class='left carousel-control' href='#carousel-custom' data-slide='prev'>
                                <i class="tf-ion-ios-arrow-left"></i>
                            </a>
                            <a class='right carousel-control' href='#carousel-custom' data-slide='next'>
                                <i class="tf-ion-ios-arrow-right"></i>
                            </a>
                        </div>
                        
                        <!-- thumb -->
                        <ol class='carousel-indicators mCustomScrollbar meartlab'>
                            <?php foreach($images as $image): ?>
                                <li data-target='#carousel-custom' data-slide-to='0' class='active'>
                                    <img src='<?= htmlspecialchars($image) ?>' alt='' />
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <form action="/item?id=<?= htmlspecialchars($item[0]['id']) ?>" method="post">
                    <div class="single-product-details">
                        <h2><?= htmlspecialchars($item[0]['title']) ?></h2>
                        <?php CSRF::csrfInputField() ?>
                        <p class="product-price">DH<?= number_format($item[0]['price'], 2) ?></p>
                        <p class="product-description mt-20">
                            <?= htmlspecialchars($item[0]['description']) ?>
                        </p>
                        <div class="product-quantity">
                            <span>Quantity:</span>
                            <div class="product-quantity-slider">
                                <input id="product-quantity" type="number" min=1 max=99 value="1" name="quantity">
                            </div>
                        </div>
                        <div class="product-category">
                            <span>Categories:</span>
                            <ul>
                                <li><a href="/products?c=<?= rawurlencode($item[0]['category']) ?>"><?= htmlspecialchars($item[0]['category']) ?></a></li>
                            </ul>
                        </div>
                        <?php if($inCart): ?>
							<button name="cart" type="submit" class="btn btn-main text-center" disabled>Added to cart</button>
						<?php else: ?>
							<button name="cart" type="submit" class="btn btn-main text-center">Add to Cart</button>
						<?php endif ?>
                    </div>
                </form>
            </div>
         </div>
    </div>
</section>
<section class="products related-products section">
	<div class="container">
		<div class="row">
			<div class="title text-center">
				<h2>Similar products by category and price</h2>
			</div>
		</div>
		<div class="row">
			<?php foreach($relatedItems as $item): ?>
    			<div class="col-md-3">
    				<div class="product-item">
    					<div class="product-thumb">
                        <img class="img-responsive" src="<?= htmlspecialchars(catalogImages($item['images'])[0]) ?>" alt="<?= htmlspecialchars($item['title']) ?>" />
    					</div>
    					<div class="product-content">
    						<h4><a href="/item?id=<?= htmlspecialchars($item['id']) ?>"><?= htmlspecialchars($item['title']) ?></a></h4>
    						<p class="price">DH <?= number_format($item['price'], 2) ?></p>
    					</div>
    				</div>
    			</div>
			<?php endforeach; ?>

		</div>
	</div>
</section>

<?php if (!defined('SHOP_PREVIEW')) require __DIR__.'/footer.php'; ?>