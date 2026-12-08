@php
/* order_status => [badge classes, icon, label] */
$statusMeta = [
'placed' => ['bg-warning-subtle text-warning-emphasis', 'bi-clock', 'Pending'],
'processing' => ['bg-primary-subtle text-primary-emphasis', 'bi-gear', 'Processing'],
'shipped' => ['bg-info-subtle text-info-emphasis', 'bi-truck', 'Shipped'],
'delivered' => ['bg-success-subtle text-success-emphasis', 'bi-check-circle', 'Delivered'],
'cancelled' => ['bg-danger-subtle text-danger-emphasis', 'bi-x-circle', 'Cancelled'],
];
$payBadge = [
'pending' => 'bg-warning-subtle text-warning-emphasis',
'paid' => 'bg-success-subtle text-success-emphasis',
'failed' => 'bg-danger-subtle text-danger-emphasis',
'refunded' => 'bg-secondary-subtle text-secondary-emphasis',
];

@endphp

<div id="tableView" class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle admin-table mb-0">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th class="d-none d-lg-table-cell">Items</th>
                    <th>Total</th>
                    <th class="d-none d-md-table-cell">Payment</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="orders-list">
            </tbody>
        </table>
    </div>
</div>

<!-- Empty state -->
<div id="emptyView" class="card border-0 shadow-sm rounded-4 d-none">
    <div class="card-body text-center py-5">
        <div class="empty-badge mx-auto mb-3"><i class="bi bi-bag"></i></div>
        <h2 class="h4">No orders yet</h2>
        <p class="text-secondary mb-4">Orders will appear here as soon as customers start buying.</p>
        <button type="button" class="btn-vk btn-light-vk" onclick="document.getElementById('resetFilters').click()">Clear filters</button>
    </div>
</div>



<script>
    let badge = {
        'placed': ['bg-warning-subtle text-warning-emphasis', 'bi-clock', 'Pending'],
        'processing': ['bg-primary-subtle text-primary-emphasis', 'bi-gear', 'Processing'],
        'shipped': ['bg-info-subtle text-info-emphasis', 'bi-truck', 'Shipped'],
        'delivered': ['bg-success-subtle text-success-emphasis', 'bi-check-circle', 'Delivered'],
        'cancelled': ['bg-danger-subtle text-danger-emphasis', 'bi-x-circle', 'Cancelled'],
    };
    let payBadge = {
        'placed': 'bg-warning-subtle text-warning-emphasis',
        'paid': 'bg-success-subtle text-success-emphasis',
        'failed': 'bg-danger-subtle text-danger-emphasis',
        'refunded': 'bg-secondary-subtle text-secondary-emphasis',
    };

    const getOrderCard = (ele) => {
        return `
                    <tr class="order-card ${ele.order_status}-order">
                        <td>
                            <a href="/admin/orders/${ele.id}" class="order-no text-decoration-none">#${ele.order_number}</a>
                            <div class="small text-secondary">ID ${ele.id} · ${new Date(ele.created_at).toLocaleDateString()}</div>
                            <div class="small text-secondary">${new Date(ele.created_at).toLocaleTimeString()}</div>
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar avatar-sm">${ele.user.first_name}</span>
                                <div class="min-w-0">
                                    <div class="fw-semibold">${ele.user.first_name} ${ele.user.last_name} #${ele.user_id}</div>
                                    <small class="text-secondary d-none d-xl-block">${ele.user.email}</small>
                                </div>
                            </div>
                        </td>

                        <td class="d-none d-lg-table-cell">
                            <div class="thumb-stack">
                            ${(ele.order_items).map((e, ind)=>{
                                if(ind>1) return;
                                return `<img src="${e.product.image}" alt="${e.product.name}" title="${e.product.name} × ${e.quantity}">`
                            })}
                            ${(ele.order_items).length>2?`<span class="more">+${(ele.order_items).length-2}</span>`:""}
                            </div>
                            <small class="text-secondary">${(ele.order_items).reduce((acc, curr)=>{return acc+=curr.quantity}, 0)} units</small>
                        </td>

                        <td class="fw-bold">₹${ele.total_amount}</td>

                        <td class="d-none d-md-table-cell">
                            <div class="pay-method"><i class="bi bi-lightning-charge"></i> Razorpay</div>
                            <span class="badge rounded-pill ${ payBadge[ele.payment_status] ?? 'bg-secondary-subtle text-secondary-emphasis' } mt-1">${ele.payment_status}</span>
                        </td>

                        <td><span class="badge rounded-pill ${badge[ele.order_status][0]} px-3 py-2"><i class="bi ${badge[ele.order_status][1]}"></i> ${badge[ele.order_status][2]}</span></td>

                        <td class="text-end text-nowrap">
                            <a href="/admin/orders/order-details/${ele.id}" class="action-btn" title="View details" aria-label="View details"><i class="bi bi-eye"></i></a>

                            <a href="/admin/orders/${ele.id}/invoice" target="_blank" class="action-btn" title="Print invoice" aria-label="Print invoice"><i class="bi bi-printer"></i></a>
                            <button type="button" class="action-btn danger cancel-order" title="Cancel order" aria-label="Cancel order" ${["delivered","cancelled"].includes(ele.order_status) ? 'disabled' : '' }}><i class="bi bi-x-circle"></i></button>
                        </td>
                    </tr>
                    `;
    }

    const updateOrdersList = (res) => {
        if (res.length <= 0) {
            $("#emptyView").show();
            $("#tableView").hide();

            return;
        }
        $(".orders-list").empty();

        res.map((ele) => $(".orders-list").append(getOrderCard(ele)));
    }

    const sendAjaxRequest = async (route, data = "") => {
        $(".orders-list").empty().append(`
                    <td class="w-100" colspan="6">
                        <div class="d-flex justify-content-center text-center m-auto">
                            <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
                              <span class="visually-hidden">Loading…</span>
                            </div>
                        </div>
                    </td>
                `);

        await $.ajax({
            url: `${route}`,
            method: "GET",
            data: data,
            success: function(res) {
                updateOrdersList(res);
            },
            error: function(xhr, status, error) {
                showToast(error);
            }
        });
    }

    $(document).ready(function() {
        sendAjaxRequest("{{ route('admin.orders') }}");
    });
</script>