// Public menu + cart for logged-in users
const MenuPage = {
    products: [],
    cart: {}, // { productId: quantity }

    init: function () {
        $("#menu-list").on("click", ".btn-add", function () {
            const id = $(this).data("id");
            MenuPage.cart[id] = (MenuPage.cart[id] || 0) + 1;
            MenuPage.renderCart();
        });
        $("#cart-list").on("click", ".btn-remove", function () {
            delete MenuPage.cart[$(this).data("id")];
            MenuPage.renderCart();
        });
        $("#btn-place-order").on("click", MenuPage.placeOrder);

        RestClient.get("products", function (products) {
            MenuPage.products = products;
            MenuPage.render();
            MenuPage.renderCart();
        }, function (message) {
            $("#menu-list").html(`<div class="col-12 alert alert-danger">${Utils.esc(message)}</div>`);
        });
    },

    render: function () {
        // Group the products by category name
        const groups = {};
        MenuPage.products.forEach(function (product) {
            (groups[product.category_name] = groups[product.category_name] || []).push(product);
        });
        const html = $.map(groups, function (products, name) {
            return `<div class="col-lg-6"><h1 class="mb-5">${Utils.esc(name)}</h1>${products.map(MenuPage.card).join("")}</div>`;
        });
        $("#menu-list").html(html.join("") || '<p class="col-12 text-center">The menu is empty.</p>');
    },

    card: function (product) {
        const available = Number(product.is_available) === 1;
        return `
            <div class="row align-items-center mb-5">
                <div class="col-4 col-sm-3">
                    <img class="w-100 rounded-circle mb-3 mb-sm-0" src="${Utils.esc(product.image_url || "img/menu-1.jpg")}" alt="">
                    <h5 class="menu-price">${Number(product.price)} KM</h5>
                </div>
                <div class="col-8 col-sm-9">
                    <h4>${Utils.esc(product.name)}</h4>
                    <p class="mb-2">${Utils.esc(product.description)}</p>
                    ${available
                        ? `<button class="btn btn-sm btn-primary btn-add user-only" data-id="${product.id}">Add to order</button>`
                        : '<span class="badge badge-secondary">Not available</span>'}
                </div>
            </div>`;
    },

    renderCart: function () {
        let total = 0;
        const rows = $.map(MenuPage.cart, function (quantity, id) {
            const product = Utils.findById(MenuPage.products, id);
            if (!product) return null; // removed from the menu in the meantime
            total += quantity * product.price;
            return `<li class="list-group-item d-flex justify-content-between align-items-center">
                <span>${quantity} × ${Utils.esc(product.name)}</span>
                <span>${Utils.price(quantity * product.price)}
                    <button class="btn btn-sm btn-outline-danger btn-remove ml-2" data-id="${id}" aria-label="Remove">&times;</button></span>
            </li>`;
        });
        $("#cart-list").html(rows.join("") || '<li class="list-group-item">Your order is empty. Add something from the menu.</li>');
        $("#cart-total").text(Utils.price(total));
        $("#btn-place-order").prop("disabled", rows.length === 0);
    },

    placeOrder: function () {
        const items = $.map(MenuPage.cart, function (quantity, id) {
            return Utils.findById(MenuPage.products, id) ? { product_id: Number(id), quantity: quantity } : null;
        });
        RestClient.post("orders", { items: items }, function (order) {
            MenuPage.cart = {};
            toastr.success("Order #" + order.id + " placed, total " + Utils.price(order.total));
            location.hash = "#/orders";
        });
    }
};
