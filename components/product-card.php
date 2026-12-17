<?php
/**
 * DPS Map - Reusable Product Mini Card Component
 * Part of DPS Map Products Catalog
 * 
 * Expected variables:
 * - $product: array containing image, my (title, description, options), en (title, description, options), id
 * - $index: integer index
 */

if (!isset($product) || empty($product)) {
    return;
}

$productId = htmlspecialchars($product['id'] ?? 'product-' . ($index ?? 0));
$productImage = htmlspecialchars($product['image'] ?? '');
$imagePath = '/assets/products/' . $productImage;
$titleMy = htmlspecialchars($product['my']['title'] ?? '');
$titleEn = htmlspecialchars($product['en']['title'] ?? '');
$searchKeywords = htmlspecialchars(strtolower($titleEn . ' ' . $titleMy));
?>

<div class="product-card" 
     role="button" 
     tabindex="0" 
     data-product-id="<?= $productId ?>" 
     data-product-index="<?= $index ?? 0 ?>"
     data-keywords="<?= $searchKeywords ?>"
     aria-haspopup="dialog"
     aria-label="<?= $titleEn ?> / <?= $titleMy ?>">
    <div class="product-card-thumb">
        <img src="<?= $imagePath ?>" 
             alt="<?= $titleEn ?> - <?= $titleMy ?>" 
             loading="lazy" 
             draggable="false" 
             oncontextmenu="return false;">
        <span class="product-card-zoom-badge" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                <line x1="11" y1="8" x2="11" y2="14"></line>
                <line x1="8" y1="11" x2="14" y2="11"></line>
            </svg>
        </span>
    </div>
    <div class="product-card-body">
        <h3 class="product-card-title">
            <span class="lang-my"><?= $titleMy ?></span>
            <span class="lang-en"><?= $titleEn ?></span>
        </h3>
    </div>
</div>
