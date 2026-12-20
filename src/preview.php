<?php
// Local-only catalogue preview. Run with php -S 127.0.0.1:8787 preview.php
if (PHP_SAPI !== 'cli-server') exit;
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if (preg_match('~^/views/(images|css|plugins)/[a-zA-Z0-9/_-]+\.(jpg|png|css|woff2?)$~D',$path)) return false;
$samples=[
 ['Terra','Bags',240,'#974d34','#f1e6de'],
 ['Slate','Watches',590,'#445566','#e5ebef'],
 ['Forest','Drinkware',180,'#275849','#e4ebe5'],
 ['Dune','Watches',460,'#a47147','#f3eade'],
 ['Ocean','Drinkware',165,'#245278','#e1ecf4'],
 ['Moss','Bags',290,'#566047','#e9eddf'],
 ['Clay','Drinkware',155,'#b35a3d','#f4e6dd'],
 ['Midnight','Bags',320,'#293e60','#e6ebf2'],
 ['Pine','Watches',520,'#244d45','#e0ebe5']
];
if ($path==='/art') {
    $index=filter_input(INPUT_GET,'i',FILTER_VALIDATE_INT);
    if (!is_int($index) || !isset($samples[$index])) { http_response_code(404); exit; }
    require __DIR__.'/illustration.php';
    illustration($samples[$index][1],$samples[$index][3],$samples[$index][4]);
    exit;
}
if (!in_array($path,['/','/products','/item','/cart'],true)) {
    http_response_code(404);
    exit;
}
define('SHOP_PREVIEW',true);
session_name('catalog_preview');
session_start();
$pdo=new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$pdo->exec('CREATE TABLE products(id INTEGER PRIMARY KEY,title TEXT,category TEXT,price REAL,description TEXT,images TEXT)');
$insert=$pdo->prepare('INSERT INTO products VALUES (?,?,?,?,?,?)');
foreach($samples as $n=>[$name,$type,$price]){
    $kind=['Bags'=>'Canvas tote','Watches'=>'Classic watch','Drinkware'=>'Travel flask'][$type];
    $insert->execute([$n+1,"$kind - $name",$type,$price,"$kind in the $name finish. Preview collection.",serialize(["/art?i=$n"])]);
}
ob_start();
?>
<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Yeummy | Catalogue</title>
<link rel="stylesheet" href="/views/plugins/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="/views/css/style.css">
<link rel="stylesheet" href="/views/css/collection.css">
<body><header style="border-bottom:1px solid #ddd"><div class="collection collection-top" style="margin:20px auto"><a href="/products"><b>YEUMMY</b> &nbsp; / &nbsp; Shop</a><a href="/cart">Shopping bag (<?= count($_SESSION['cart']??[]) ?>)</a></div></header>
<?php
if ($path==='/cart') {
    require_once __DIR__.'/catalog.php';
    echo '<main class="collection"><h1>Shopping bag</h1>';
    $total=0;
    foreach($_SESSION['cart']??[] as $line){
        $total+=$line['quantity']*$line['price'];
        echo '<p>'.catalogEscape($line['title']).' × '.$line['quantity'].'</p>';
    }
    echo '<strong>DH '.number_format($total,2).'</strong><p>Preview only. No payment.</p></main>';
} else require __DIR__.($path==='/item'?'/views/item.php':'/views/products.php');
?>
</body></html>
