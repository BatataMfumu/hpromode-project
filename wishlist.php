<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int) (isset($_POST['product_id']) ? $_POST['product_id'] : 0);

    if (isset($_POST['remove_wishlist'])) {
        remove_from_wishlist($pdo, $productId, (int) $user['id']);
        flash('success', 'Article retire des favoris.');
        redirect('wishlist.php');
    }

    if (isset($_POST['move_to_cart'])) {
        $statement = $pdo->prepare('SELECT id, stock, color_options, size_options FROM products WHERE id = ? AND is_active = 1');
        $statement->execute(array($productId));
        $product = $statement->fetch();

        if ($product) {
            $colors = parse_options($product['color_options']);
            $sizes = parse_options($product['size_options']);
            add_to_cart($pdo, $productId, 1, isset($sizes[0]) ? $sizes[0] : '', isset($colors[0]) ? $colors[0] : '');
            flash('success', 'Article ajoute au panier.');
        }

        redirect('wishlist.php');
    }
}

$wishlistProducts = fetch_wishlist_products($pdo, (int) $user['id']);
$pageTitle = 'Favoris';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner compact-banner">
    <div class="container">
        <p class="eyebrow">Favoris HPROMODE</p>
        <h1 class="section-title text-white">Ma wishlist</h1>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if ($wishlistProducts === array()): ?>
            <div class="glass-panel text-center py-5">
                <h2 class="section-title">Votre wishlist est vide.</h2>
                <p class="small-muted">Ajoutez vos pieces preferees pour les retrouver rapidement.</p>
                <a class="btn btn-dark" href="<?= e(base_url('shop.php')) ?>">Explorer la boutique</a>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($wishlistProducts as $product): ?>
                    <article class="product-card reveal-up">
                        <a class="product-card-link" href="<?= e(base_url('product-details.php?id=' . (int) $product['id'])) ?>">
                            <div class="product-card-media">
                                <img src="<?= e(media_url($product['main_image'])) ?>" alt="<?= e($product['name']) ?>">
                                <span class="product-chip"><?= e($product['category_name']) ?></span>
                            </div>
                            <div class="product-card-body">
                                <div class="product-card-header">
                                    <div>
                                        <h3><?= e($product['name']) ?></h3>
                                        <p><?= e(excerpt_text($product['description'], 90)) ?></p>
                                    </div>
                                </div>
                                <div class="product-card-footer">
                                    <strong><?= format_price((float) ($product['promo_price'] ?: $product['price'])) ?></strong>
                                    <span class="product-card-cta">Voir le produit</span>
                                </div>
                            </div>
                        </a>
                        <div class="product-card-action d-flex gap-2 flex-wrap">
                            <form method="post">
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <button class="btn btn-dark btn-sm" type="submit" name="move_to_cart" value="1">Ajouter au panier</button>
                            </form>
                            <form method="post">
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <button class="btn btn-outline-danger btn-sm" type="submit" name="remove_wishlist" value="1">Retirer</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
