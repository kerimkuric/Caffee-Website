const ProductsPage = {
    rows: [],

    init: function () {
        ProductsPage.load();
        RestClient.get("categories", function (categories) {
            $("#product-category").html(Utils.options(categories));
        });

        $("#btn-new").on("click", function () { ProductsPage.openForm(); });
        $("#products-table")
            .on("click", ".btn-edit", function () { ProductsPage.openForm(Utils.findById(ProductsPage.rows, $(this).data("id"))); })
            .on("click", ".btn-delete", function () { ProductsPage.remove($(this).data("id")); });
        $("#product-form").on("submit", ProductsPage.save);
    },

    load: function () {
        RestClient.get("products", function (rows) {
            ProductsPage.rows = rows;
            Utils.table("#products-table", [
                { title: "ID", data: "id" },
                { title: "Name", data: "name" },
                { title: "Category", data: "category_name" },
                { title: "Price (KM)", data: "price" },
                { title: "Available", data: "is_available", render: function (value) { return Number(value) === 1 ? "Yes" : "No"; } },
                { title: "", data: "id", orderable: false, render: function (id) {
                    return Utils.button("edit", "Edit", id, "btn-secondary") + Utils.button("delete", "Delete", id, "btn-outline-danger");
                } }
            ], rows);
        });
    },

    openForm: function (row) {
        Utils.fillForm("#product-form", row);
        $("#product-modal").modal("show");
    },

    save: function (event) {
        event.preventDefault();
        const data = Utils.formData(this);
        const done = function (row, message) {
            $("#product-modal").modal("hide");
            toastr.success(message);
            ProductsPage.load();
        };
        if (data.id) RestClient.put("products/" + data.id, data, done);
        else RestClient.post("products", data, done);
    },

    remove: function (id) {
        if (!confirm("Delete this product?")) return;
        RestClient.delete("products/" + id, function (data, message) {
            toastr.success(message);
            ProductsPage.load();
        });
    }
};
