<?php
/**
 * DPS Map - Reusable Product Detail Modal Component
 * Part of DPS Map Products Catalog
 * 
 * Provides an Amazon-style descriptive popup box for product details,
 * interactive size/material selectors, dynamic price updates, and order action.
 */
?>

<!-- PRODUCT DETAIL POPUP MODAL -->
<div class="product-modal-backdrop" id="productModal" role="dialog" aria-modal="true" aria-labelledby="modalProductTitle" aria-hidden="true">
    <div class="product-modal-dialog">
        <button type="button" class="product-modal-close" id="closeProductModal" aria-label="Close dialog">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>

        <div class="product-modal-grid">
            <!-- LEFT: Product Media / Image Preview -->
            <div class="product-modal-media">
                <div class="product-modal-img-wrap">
                    <img id="modalProductImage" 
                         src="" 
                         alt="" 
                         draggable="false" 
                         oncontextmenu="return false;">
                </div>
            </div>

            <!-- RIGHT: Product Details, Options & Order Action -->
            <div class="product-modal-content">
                <div class="product-modal-header">
                    <span class="product-modal-badge" data-i18n="catalogBadge">DPS Map Catalog</span>
                    <h2 class="product-modal-title" id="modalProductTitle">
                        <span class="lang-my" id="modalTitleMy"></span>
                        <span class="lang-en" id="modalTitleEn"></span>
                    </h2>
                </div>

                <div class="product-modal-description">
                    <p class="lang-my" id="modalDescMy"></p>
                    <p class="lang-en" id="modalDescEn"></p>
                </div>

                <!-- SPECIFICATIONS & OPTIONS SELECTOR -->
                <div class="product-modal-options" id="modalOptionsContainer">
                    <div class="options-header">
                        <label class="options-label">
                            <span class="lang-my">ဆိုဒ်နှင့် ပစ္စည်း ရွေးချယ်ရန်</span>
                            <span class="lang-en">Select Size &amp; Material</span>
                        </label>
                    </div>
                    <div class="options-pills" id="modalOptionsList" role="radiogroup" aria-label="Product Options">
                        <!-- Dynamically populated via JS -->
                    </div>
                </div>

                <!-- CUSTOM INQUIRY NOTICE (Shown when no options exist) -->
                <div class="product-modal-custom-notice" id="modalCustomNotice" style="display: none;">
                    <div class="notice-icon">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                    </div>
                    <div class="notice-text">
                        <span class="lang-my">ဤမြေပုံအတွက် စိတ်ကြိုက်ဆိုဒ်နှင့် ပစ္စည်း ရွေးချယ်မှုများအတွက် DPS သို့ တိုက်ရိုက် ဆက်သွယ်စုံစမ်းနိုင်ပါသည်။</span>
                        <span class="lang-en">Custom sizes and materials are available for this map. Please contact DPS directly for pricing and inquiries.</span>
                    </div>
                </div>

                <!-- PRICE & ACTIONS FOOTER -->
                <div class="product-modal-footer">
                    <div class="product-modal-price-box">
                        <span class="price-caption">
                            <span class="lang-my">ကျသင့်ငွေ</span>
                            <span class="lang-en">Price</span>
                        </span>
                        <div class="product-modal-price" id="modalProductPrice">
                            <span class="lang-my" id="modalPriceMy">-</span>
                            <span class="lang-en" id="modalPriceEn">-</span>
                        </div>
                    </div>

                    <div class="product-modal-actions">
                        <button type="button" class="btn btn-primary product-order-btn" id="modalOrderBtn">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            <span class="lang-my">အခုပဲ မှာယူမည်</span>
                            <span class="lang-en">Order Now</span>
                        </button>
                        <a href="https://dpsmap.com/contact/" class="btn btn-secondary product-contact-btn">
                            <span class="lang-my">စုံစမ်းရန်</span>
                            <span class="lang-en">Inquire</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DUMMY ORDER NOTIFICATION TOAST -->
<div class="order-toast" id="orderToast" role="alert" aria-live="assertive" aria-hidden="true">
    <div class="order-toast-content">
        <div class="order-toast-icon">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
        </div>
        <div class="order-toast-body">
            <h4 class="order-toast-title">
                <span class="lang-my">မှာယူမှု စိတ်ဝင်စားမှုအတွက် ကျေးဇူးတင်ပါသည်</span>
                <span class="lang-en">Order Request Received</span>
            </h4>
            <p class="order-toast-msg" id="orderToastMessage">
                <span class="lang-my">အွန်လိုင်းမှ တိုက်ရိုက်ငွေချေစနစ်ကို မကြာမီ ဖြည့်စွက်ပေးပါမည်။ လူကြီးမင်းရွေးချယ်ထားသော မြေပုံကို အမြန်ဆုံး ရယူနိုင်ရန် DPS ဖုန်းလိုင်း သို့မဟုတ် Contact စာမျက်နှာမှ ဆက်သွယ်ပေးပါရန် မေတ္တာရပ်ခံအပ်ပါသည်။</span>
                <span class="lang-en">Online checkout integration is coming soon! To complete your order for this map immediately, please reach out via our contact page or call us directly.</span>
            </p>
        </div>
        <button type="button" class="order-toast-close" id="closeOrderToast" aria-label="Close notification">×</button>
    </div>
</div>
