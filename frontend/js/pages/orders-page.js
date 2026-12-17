// Customers see their own orders, admins manage all orders and their items
const OrdersPage = {
    currentId: null, // the order that is open in the modal

    init: function () {
        OrdersPage.load();
        if (Auth.isAdmin()) {
            RestClient.get("products", function (products) {
                $("#item-product").html(Utils.options(products));
            });
        }

        $("#orders-table")
            .on("click", ".btn-view", function () { OrdersPage.open($(this).data("id")); })
            .on("click", ".btn-delete", function () { OrdersPage.remove($(this).data("id")); });

        $("#order-status-form").on("submit", function (event) {
            event.preventDefault();
            RestClient.put("orders/" + OrdersPage.currentId, Utils.formData(this), OrdersPage.changed);
        });
        $("#item-form").on("submit", function (event) {
            event.preventDefault();
            const data = Utils.formData(this);
            data.order_id = OrdersPage.currentId;
            RestClient.post("order-items", data, OrdersPage.changed);
        });
        $("#order-items")
            .on("click", ".btn-save-item", function () {
                const quantity = $(this).closest("li").find("input").val();
                RestClient.put("order-items/" + $(this).data("id"), { quantity: quantity }, OrdersPage.changed);
            })
            .on("click", ".btn-delete-item", function () {
                if (confirm("Remove this item?")) RestClient.delete("order-items/" + $(this).data("id"), OrdersPage.changed);
            });
    },

    load: function () {
        const admin = Auth.isAdmin();
        RestClient.get("orders", function (rows) {
            const columns = [
                { title: "ID", data: "id" },
                { title: "Date", data: "created_at", render: function (date) { return Utils.esc(String(date).slice(0, 16)); } },
                { title: "Total (KM)", data: "total" },
                { title: "Status", data: "status" },
                { title: "", data: "id", orderable: false, render: function (id) {
                    return Utils.button("view", admin ? "Edit" : "View", id, "btn-secondary")
                        + (admin ? Utils.button("delete", "Delete", id, "btn-outline-danger") : "");
                } }
            ];
            if (admin) columns.splice(1, 0, { title: "Customer", data: "user_name" });
            Utils.table("#orders-table", columns, rows);
        });
    },

    open: function (id) {
        RestClient.get("orders/" + id, function (order) {
            OrdersPage.currentId = order.id;
            $("#order-title").text("Order #" + order.id);
            $("#order-total").text(Utils.price(order.total));
            $("#order-status-form [name=status]").val(order.status);
            $("#order-items").html(order.items.map(OrdersPage.item).join("") || '<li class="list-group-item">No items.</li>');
            $("#order-modal").modal("show");
        });
    },

    item: function (item) {
        const controls = `
            <span class="text-nowrap">
                <input type="number" class="form-control form-control-sm d-inline-block" style="width: 70px" min="1" value="${item.quantity}" aria-label="Quantity">
                ${Utils.button("save-item", "Save", item.id, "btn-secondary")}
                ${Utils.button("delete-item", "&times;", item.id, "btn-outline-danger")}
            </span>`;
        return `<li class="list-group-item d-flex justify-content-between align-items-center">
            <span>${item.quantity} × ${Utils.esc(item.product_name)} (${Utils.price(item.unit_price)})</span>
            ${Auth.isAdmin() ? controls : ""}
        </li>`;
    },

    // After every change: fresh order in the modal and fresh list behind it
    changed: function (data, message) {
        toastr.success(message);
        OrdersPage.open(OrdersPage.currentId);
        OrdersPage.load();
    },

    remove: function (id) {
        if (!confirm("Delete this order?")) return;
        RestClient.delete("orders/" + id, function (data, message) {
            toastr.success(message);
            OrdersPage.load();
        });
    }
};
