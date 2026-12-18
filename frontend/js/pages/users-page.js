const UsersPage = {
    rows: [],

    init: function () {
        UsersPage.load();

        $("#btn-new").on("click", function () { UsersPage.openForm(); });
        $("#users-table")
            .on("click", ".btn-edit", function () { UsersPage.openForm(Utils.findById(UsersPage.rows, $(this).data("id"))); })
            .on("click", ".btn-delete", function () { UsersPage.remove($(this).data("id")); });
        $("#user-form").on("submit", UsersPage.save);
    },

    load: function () {
        RestClient.get("users", function (rows) {
            UsersPage.rows = rows;
            Utils.table("#users-table", [
                { title: "ID", data: "id" },
                { title: "First name", data: "first_name" },
                { title: "Last name", data: "last_name" },
                { title: "Email", data: "email" },
                { title: "Phone", data: "phone" },
                { title: "Role", data: "role" },
                { title: "", data: "id", orderable: false, render: function (id) {
                    return Utils.button("edit", "Edit", id, "btn-secondary") + Utils.button("delete", "Delete", id, "btn-outline-danger");
                } }
            ], rows);
        });
    },

    openForm: function (row) {
        Utils.fillForm("#user-form", row);
        // A new user needs a password, for an existing one it is optional
        $("#user-form [name=password]").prop("required", !row).attr("placeholder", row ? "Leave empty to keep the old one" : "");
        $("#user-modal").modal("show");
    },

    save: function (event) {
        event.preventDefault();
        const data = Utils.formData(this);
        if (data.password === "") delete data.password;
        const done = function (row, message) {
            $("#user-modal").modal("hide");
            toastr.success(message);
            UsersPage.load();
        };
        if (data.id) RestClient.put("users/" + data.id, data, done);
        else RestClient.post("users", data, done);
    },

    remove: function (id) {
        if (!confirm("Delete this user with all their orders, reservations and reviews?")) return;
        RestClient.delete("users/" + id, function (data, message) {
            toastr.success(message);
            UsersPage.load();
        });
    }
};
