const CategoriesPage = {
    rows: [],

    init: function () {
        CategoriesPage.load();

        $("#btn-new").on("click", function () { CategoriesPage.openForm(); });
        $("#categories-table")
            .on("click", ".btn-edit", function () { CategoriesPage.openForm(Utils.findById(CategoriesPage.rows, $(this).data("id"))); })
            .on("click", ".btn-delete", function () { CategoriesPage.remove($(this).data("id")); });
        $("#category-form").on("submit", CategoriesPage.save);
    },

    load: function () {
        RestClient.get("categories", function (rows) {
            CategoriesPage.rows = rows;
            Utils.table("#categories-table", [
                { title: "ID", data: "id" },
                { title: "Name", data: "name" },
                { title: "Description", data: "description" },
                { title: "", data: "id", orderable: false, render: function (id) {
                    return Utils.button("edit", "Edit", id, "btn-secondary") + Utils.button("delete", "Delete", id, "btn-outline-danger");
                } }
            ], rows);
        });
    },

    openForm: function (row) {
        Utils.fillForm("#category-form", row);
        $("#category-modal").modal("show");
    },

    save: function (event) {
        event.preventDefault();
        const data = Utils.formData(this);
        const done = function (row, message) {
            $("#category-modal").modal("hide");
            toastr.success(message);
            CategoriesPage.load();
        };
        if (data.id) RestClient.put("categories/" + data.id, data, done);
        else RestClient.post("categories", data, done);
    },

    remove: function (id) {
        if (!confirm("Delete this category?")) return;
        RestClient.delete("categories/" + id, function (data, message) {
            toastr.success(message);
            CategoriesPage.load();
        });
    }
};
