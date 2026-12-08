// /* ==========================================================================
//    wishlist.js — wishlist page behaviour (jQuery)
//    Remove item · Move to cart · Move all · Clear wishlist · Live totals
//    ========================================================================== */
// $(function () {
//     var toast = new bootstrap.Toast(document.getElementById('appToast'), { delay: 2500 });

//     /* ---------- Helpers ---------- */
//     function formatINR(amount) {
//         return '₹' + amount.toLocaleString('en-IN');
//     }

//     function showToast(message, icon) {
//         $('#toastMsg').text(message);
//         $('#toastIcon').attr('class', 'bi ' + (icon || 'bi-check-circle-fill') + ' me-2');
//         toast.show();
//     }

//     function setBadge($badges, count) {
//         $badges.text(count).toggle(count > 0);
//     }

//     function addToCartCount(by) {
//         var current = parseInt($('.cart-count').first().text(), 10) || 0;
//         setBadge($('.cart-count'), current + by);
//     }

//     /* ---------- Refresh counts, totals and empty state ---------- */
//     function refresh() {
//         var $items = $('.wishlist-item');
//         var total = 0;
//         var inStock = 0;

//         $items.each(function () {
//             total += Number($(this).data('price')) || 0;
//             if ($(this).data('stock') === 'in') { inStock++; }
//         });

//         var count = $items.length;
//         $('#itemCount').text(count);
//         $('#itemLabel').text(count === 1 ? 'item saved' : 'items saved');
//         $('#totalValue').text(formatINR(total));
//         $('#inStockCount').text(inStock);
//         $('#moveAll').prop('disabled', inStock === 0);
//         $('#clearAllBtn').prop('disabled', count === 0);

//         setBadge($('.wishlist-count'), count);

//         $('#wishlistContent').toggleClass('d-none', count === 0);
//         $('#emptyState').toggleClass('d-none', count !== 0);
//     }

//     function removeItem($item, afterRemove) {
//         $item.fadeOut(250, function () {
//             $(this).remove();
//             refresh();
//             if (afterRemove) { afterRemove(); }
//         });
//     }

//     /* ---------- Remove a single item ---------- */
//     $('#wishlistGrid').on('click', '.remove-item', function () {
//         removeItem($(this).closest('.wishlist-item'), function () {
//             showToast('Removed from your wishlist', 'bi-heartbreak-fill');
//         });
//     });

//     /* ---------- Move one item to cart ---------- */
//     $('#wishlistGrid').on('click', '.move-to-cart', function () {
//         var $item = $(this).closest('.wishlist-item');
//         var name = $item.find('.product-title a').text();
//         addToCartCount(1);
//         removeItem($item, function () {
//             showToast(name + ' moved to your cart');
//         });
//     });

//     /* ---------- Move all in-stock items to cart ---------- */
//     $('#moveAll').on('click', function () {
//         var $inStock = $('.wishlist-item[data-stock="in"]');
//         if ($inStock.length === 0) {
//             showToast('No in-stock items to move', 'bi-info-circle-fill');
//             return;
//         }
//         var moved = $inStock.length;
//         addToCartCount(moved);
//         $inStock.fadeOut(250).promise().done(function () {
//             $inStock.remove();
//             refresh();
//             showToast(moved + (moved === 1 ? ' item' : ' items') + ' moved to your cart');
//         });
//     });

//     /* ---------- Clear whole wishlist (after modal confirmation) ---------- */
//     $('#confirmClear').on('click', function () {
//         var modal = bootstrap.Modal.getInstance(document.getElementById('clearModal'));
//         if (modal) { modal.hide(); }
//         $('.wishlist-item').fadeOut(250).promise().done(function () {
//             $('.wishlist-item').remove();
//             refresh();
//             showToast('Your wishlist has been cleared', 'bi-trash3-fill');
//         });
//     });

//     refresh();
// });