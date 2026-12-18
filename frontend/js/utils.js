// Small helpers shared by all pages
const Utils = {
    // Always use this when a value from the server goes into HTML (protects from XSS)
    esc: function (value) {
        return String(value == null ? "" : value)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");
    },

    price: function (value) {
        return Number(value).toFixed(2) + " KM";
    },

    // Form fields -> { name: value }
    formData: function (form) {
        const data = {};
        $(form).serializeArray().forEach(function (field) {
            data[field.name] = field.value.trim();
        });
        return data;
    },

    // { name: value } -> form fields. Without a row the form is only emptied.
    fillForm: function (form, row) {
        $(form)[0].reset();
        $(form).find("[type=hidden]").val("");
        $.each(row || {}, function (name, value) {
            $(form).find("[name='" + name + "']").val(value);
        });
    },

    button: function (action, label, id, style) {
        return `<button class="btn btn-sm ${style} btn-${action}" data-id="${id}">${label}</button> `;
    },

    // Draws a DataTable. Columns without their own render are shown as plain text.
    table: function (selector, columns, rows) {
        if ($.fn.DataTable.isDataTable(selector)) {
            $(selector).DataTable().destroy();
            $(selector).empty();
        }
        $(selector).DataTable({
            data: rows,
            columns: columns,
            columnDefs: [{ targets: "_all", render: $.fn.dataTable.render.text() }],
            order: [],
            pageLength: 10
        });
    },

    findById: function (rows, id) {
        return rows.find(function (row) { return Number(row.id) === Number(id); });
    },

    // <option> list for a <select>
    options: function (rows) {
        return rows.map(function (row) {
            return `<option value="${row.id}">${Utils.esc(row.name)}</option>`;
        }).join("");
    }
};
