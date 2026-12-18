// Same page for both roles: the API returns different numbers
const DashboardPage = {
    labels: {
        open_orders: "Open orders",
        pending_reservations: "Reservations to confirm",
        products: "Menu products",
        users: "Registered users",
        my_orders: "My orders",
        total_spent: "Total spent (KM)",
        upcoming_reservations: "Upcoming reservations",
        my_reviews: "My reviews"
    },

    init: function () {
        RestClient.get("auth/me", function (user) {
            $("#dashboard-title").text("Hello, " + user.first_name);
        });

        RestClient.get("dashboard", function (stats) {
            $("#dashboard-stats").html($.map(stats, function (value, key) {
                return `
                    <div class="col-6 col-md-3 mb-4">
                        <div class="bg-secondary text-center p-4 h-100">
                            <h1 class="text-primary">${Utils.esc(value)}</h1>
                            <p class="text-white m-0">${DashboardPage.labels[key]}</p>
                        </div>
                    </div>`;
            }).join(""));
        });

        RestClient.get("orders", function (orders) {
            const rows = orders.slice(0, 5).map(function (order) {
                return `<li class="list-group-item d-flex justify-content-between">
                    <span>#${order.id} ${Utils.esc(order.user_name)}</span>
                    <span>${Utils.price(order.total)} · ${Utils.esc(order.status)}</span>
                </li>`;
            });
            $("#dashboard-orders").html(rows.join("") || '<li class="list-group-item">No orders yet.</li>');
        });
    }
};
