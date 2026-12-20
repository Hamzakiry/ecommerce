<?php
global $pdo;
require_once __DIR__.'/../catalog.php';
if (!defined('SHOP_PREVIEW')) require __DIR__.'/header.php';
extract(catalogPage($pdo, $_GET + $_POST));
$categories=$pdo->query('SELECT DISTINCT category FROM products ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
?>
<main class="collection">
  <div class="collection-top"><h1>Shop the collection</h1><span><?= $total ?> <?= $total===1?'product':'products' ?></span></div>
  <form action="/products" method="get">
    <label>Search<input type="search" name="q" placeholder="Name or keyword" value="<?= catalogEscape($filters['q']) ?>"></label>
    <label>Category<select name="c"><option value="">All categories</option>
    <?php foreach($categories as $c): ?><option <?= $filters['c']===$c?'selected':'' ?>><?= catalogEscape($c) ?></option><?php endforeach ?>
    </select></label>
    <label>Budget (DH)<input name="max" type="number" min="0" step="0.01" placeholder="Max price" value="<?= catalogEscape($filters['max']) ?>"></label>
    <label>Sort by<select name="sort">
    <?php foreach(['new'=>'Newest','low'=>'Price: low to high','high'=>'Price: high to low'] as $key=>$label): ?>
    <option value="<?= $key ?>" <?= $filters['sort']===$key?'selected':'' ?>><?= $label ?></option>
    <?php endforeach ?></select></label>
    <button>Apply filters</button><a href="/products">Reset</a>
  </form>
  <?php if(!$total): ?><h2>No matching products</h2><p>Try a higher budget or <a href="/products">clear all filters</a>.</p><?php endif ?>
  <div class="collection-grid">
  <?php foreach($products as $product): ?>
    <a href="/item?id=<?= (int)$product['id'] ?>">
      <img loading="lazy" src="<?= catalogEscape(catalogImages($product['images'])[0]) ?>" alt="">
      <small><?= catalogEscape($product['category']) ?></small>
      <div><?= catalogEscape($product['title']) ?><strong>DH <?= number_format($product['price'],2) ?></strong></div>
    </a>
  <?php endforeach ?>
  </div>
  <?php if($pages>1): ?><nav aria-label="Product pages">
  <?php foreach(array_unique([1,...range(max(1,$page-2),min($pages,$page+2)),$pages]) as $i): ?>
    <a <?= $i===$page?'aria-current="page"':'' ?> href="/products?<?= catalogEscape(http_build_query($filters+['p'=>$i])) ?>"><?= $i ?></a>
  <?php endforeach ?></nav><?php endif ?>
</main>
<?php if (!defined('SHOP_PREVIEW')) require __DIR__.'/footer.php'; ?>
