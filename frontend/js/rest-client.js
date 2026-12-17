// The only place in the application that calls the API.
// onSuccess(data, message) and onError(message) are callbacks.
const RestClient = {
    get: function (url, onSuccess, onError) {
        RestClient.request("GET", url, null, onSuccess, onError);
    },
    post: function (url, data, onSuccess, onError) {
        RestClient.request("POST", url, data, onSuccess, onError);
    },
    put: function (url, data, onSuccess, onError) {
        RestClient.request("PUT", url, data, onSuccess, onError);
    },
    delete: function (url, onSuccess, onError) {
        RestClient.request("DELETE", url, null, onSuccess, onError);
    },

    request: function (method, url, data, onSuccess, onError) {
        $.ajax({
            url: window.KK_API + "/api/" + url,
            type: method,
            contentType: "application/json",
            dataType: "json",
            data: data ? JSON.stringify(data) : undefined,
            beforeSend: function (xhr) {
                const token = Auth.getToken();
                if (token) xhr.setRequestHeader("Authorization", "Bearer " + token);
            },
            success: function (response) {
                if (onSuccess) onSuccess(response.data, response.message);
            },
            error: function (xhr) {
                RestClient.handleError(xhr, url, onError);
            }
        });
    },

    handleError: function (xhr, url, onError) {
        const message = (xhr.responseJSON && xhr.responseJSON.message)
            || (xhr.status === 0 ? "Cannot reach the server. Is the backend running?" : "Unexpected error (" + xhr.status + ").");

        // 401: we do not know who you are -> login page
        if (xhr.status === 401 && url !== "auth/login") {
            Auth.clear();
            toastr.warning("Please log in again.", message);
            location.hash = "#/login";
            return;
        }
        // 403: we know who you are, but you may not do this
        if (xhr.status === 403) {
            toastr.error(message, "Not allowed");
            return;
        }
        if (onError) onError(message);
        else toastr.error(message);
    }
};
