// Everyone reads reviews. Users write and change their own, admins can change all.
const ReviewsPage = {
    rows: [],

    init: function () {
        ReviewsPage.load();
        RestClient.get("products", function (products) {
            $("#review-product").append(Utils.options(products));
        });

        $("#btn-new").on("click", function () { ReviewsPage.openForm(); });
        $("#review-list")
            .on("click", ".btn-edit", function () { ReviewsPage.openForm(Utils.findById(ReviewsPage.rows, $(this).data("id"))); })
            .on("click", ".btn-delete", function () { ReviewsPage.remove($(this).data("id")); });
        $("#review-form").on("submit", ReviewsPage.save);
    },

    load: function () {
        RestClient.get("reviews", function (rows) {
            ReviewsPage.rows = rows;
            $("#review-list").html(rows.map(ReviewsPage.card).join("") || '<p class="col-12 text-center">No reviews yet.</p>');
        }, function (message) {
            $("#review-list").html(`<div class="col-12 alert alert-danger">${Utils.esc(message)}</div>`);
        });
    },

    card: function (review) {
        const user = Auth.getUser();
        const mine = user && (user.role === "admin" || Number(review.user_id) === Number(user.id));
        return `
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="kk-review h-100 p-4">
                    <div class="text-primary mb-2" aria-label="${review.rating} of 5">${"★".repeat(review.rating)}${"☆".repeat(5 - review.rating)}</div>
                    <p>${Utils.esc(review.comment)}</p>
                    <h5 class="mb-0">${Utils.esc(review.user_name)}</h5>
                    <p class="small text-muted">${Utils.esc(review.product_name || "Kod Kere")}</p>
                    ${mine ? Utils.button("edit", "Edit", review.id, "btn-secondary") + Utils.button("delete", "Delete", review.id, "btn-outline-danger") : ""}
                </div>
            </div>`;
    },

    openForm: function (row) {
        Utils.fillForm("#review-form", row);
        $("#review-modal").modal("show");
    },

    save: function (event) {
        event.preventDefault();
        const data = Utils.formData(this);
        const done = function (row, message) {
            $("#review-modal").modal("hide");
            toastr.success(message);
            ReviewsPage.load();
        };
        if (data.id) RestClient.put("reviews/" + data.id, data, done);
        else RestClient.post("reviews", data, done);
    },

    remove: function (id) {
        if (!confirm("Delete this review?")) return;
        RestClient.delete("reviews/" + id, function (data, message) {
            toastr.success(message);
            ReviewsPage.load();
        });
    }
};
