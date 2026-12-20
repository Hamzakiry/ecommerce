<?php
function catalogEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function catalogImages($raw) {
    $list = @unserialize($raw, ['allowed_classes'=>false]);
    return is_array($list) && isset($list[0]) && is_string($list[0])
        ? array_filter($list, 'is_string') : ['/views/images/shop/products/modal-product.jpg'];
}

function catalogPage(PDO $pdo, array $input) {
    $filters = [];
    foreach (['q','c','max','sort'] as $key) {
        $filters[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
    }
    $orders = ['new'=>'id DESC','low'=>'price ASC, id DESC','high'=>'price DESC, id DESC'];
    if (!isset($orders[$filters['sort']])) $filters['sort']='new';
    $where = ['1=1'];
    $args = [];
    if ($filters['q'] !== '') {
        $where[] = "(title LIKE ? ESCAPE '!' OR description LIKE ? ESCAPE '!')";
        $term = '%'.strtr($filters['q'], ['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
        array_push($args,$term,$term);
    }
    if ($filters['c'] !== '') {
        $where[] = 'category = ?';
        $args[] = $filters['c'];
    }
    if (preg_match('/^[0-9]{1,9}([.][0-9]{1,2})?$/D',$filters['max'])) {
        $where[] = 'price <= ?';
        $args[] = $filters['max'];
    } else $filters['max']='';
    $from = ' FROM products WHERE '.implode(' AND ',$where);
    $count = $pdo->prepare('SELECT COUNT(*)'.$from);
    $count->execute($args);
    $total = (int)$count->fetchColumn();
    $pages = max(1,(int)ceil($total/9));
    $page = min($pages,max(1,(int)filter_var($input['p'] ?? 1,FILTER_VALIDATE_INT)));
    $query = $pdo->prepare('SELECT *'.$from.' ORDER BY '.$orders[$filters['sort']].' LIMIT 9 OFFSET '.(($page-1)*9));
    $query->execute($args);
    $products = $query->fetchAll(PDO::FETCH_ASSOC);
    return compact('products','filters','page','pages','total');
}

function relatedProducts(PDO $pdo, array $product) {
    $query=$pdo->prepare('SELECT * FROM products WHERE category=? AND id<>? ORDER BY ABS(price - ?), id LIMIT 4');
    $query->execute([$product['category'],$product['id'],$product['price']]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}
