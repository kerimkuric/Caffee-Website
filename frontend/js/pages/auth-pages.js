// Login, register and profile
const LoginPage = {
    init: function () {
        $("#login-form").on("submit", function (event) {
            event.preventDefault(); // no page reload
            RestClient.post("auth/login", Utils.formData(this), LoginPage.enter);
        });
    },

    // Also used after registration: the API answers with { user, token } in both cases
    enter: function (result) {
        Auth.saveToken(result.token);
        toastr.success("Welcome, " + Utils.esc(result.user.first_name) + "!");
        location.hash = "#/dashboard";
    }
};

const RegisterPage = {
    init: function () {
        $("#register-form").on("submit", function (event) {
            event.preventDefault();
            RestClient.post("auth/register", Utils.formData(this), LoginPage.enter);
        });
    }
};

const ProfilePage = {
    init: function () {
        ProfilePage.load();
        $("#profile-form").on("submit", function (event) {
            event.preventDefault();
            const data = Utils.formData(this);
            if (data.password === "") delete data.password; // empty = keep the old one
            RestClient.put("users/" + Auth.getUser().id, data, function () {
                toastr.success("Profile saved.");
                ProfilePage.load();
            });
        });
    },

    load: function () {
        RestClient.get("auth/me", function (user) {
            $("#profile-name").text(user.first_name + " " + user.last_name);
            $("#profile-role").text(user.role);
            Utils.fillForm("#profile-form", user);
        });
    }
};
