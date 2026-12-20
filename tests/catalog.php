<?php
require __DIR__.'/../src/catalog.php';
$db=new PDO('sqlite::memory:');
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->exec('CREATE TABLE products(id INTEGER PRIMARY KEY,title TEXT,category TEXT,price REAL,description TEXT)');
$insert=$db->prepare('INSERT INTO products VALUES(?,?,?,?,?)');
for($n=1;$n<=14;$n++) $insert->execute([$n,"Bag $n",'Bags',$n*10,'Cotton']);
$insert->execute([15,'Flask','Accessories',55,'Steel']);
function check($condition) {
    if (!$condition) throw new RuntimeException('Catalog regression');
}
$page=catalogPage($db,['c'=>'Bags','q'=>'cotton','sort'=>'low','max'=>'120','p'=>99]);
check($page['total']===12 && $page['page']===2);
check(array_column($page['products'],'id')==[10,11,12]);
check(catalogPage($db,['q'=>'%'])['total']===0);
check(catalogPage($db,['sort'=>'high','p'=>-1])['products'][0]['id']==14);
check(array_column(relatedProducts($db,['category'=>'Bags','price'=>50,'id'=>5]),'id')==[4,6,3,7]);
echo "Catalog checks passed\n";
