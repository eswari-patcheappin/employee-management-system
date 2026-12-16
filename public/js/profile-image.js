document.addEventListener("DOMContentLoaded", function () {

    const input = document.getElementById("profile_image");
    const preview = document.getElementById("imagePreview");
    const defaultAvatar = document.getElementById("defaultAvatar");
    const removeButton = document.getElementById("removeImage");
    const removeField = document.getElementById("removeProfileImage");
    const error = document.getElementById("imageError");
    const fileName = document.getElementById("selectedFileName");

    if (!input || !preview || !defaultAvatar ||
        !removeButton || !removeField || !error || !fileName) {
        return;
    }

    const originalImage = preview.getAttribute("src");

    let objectUrl = null;

    function releasePreview() {

        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }
    }

    function restorePreview() {

        releasePreview();

        if (originalImage && removeField.value !== "1") {

            preview.src = originalImage;
            preview.hidden = false;
            defaultAvatar.hidden = true;

        } else {

            preview.removeAttribute("src");
            preview.hidden = true;
            defaultAvatar.hidden = false;
        }

        fileName.textContent = "";
    }

    input.addEventListener("change", function () {

        error.textContent = "";

        const file = input.files[0];

        if (!file) {
            restorePreview();
            return;
        }

        const allowedTypes = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];

        if (!allowedTypes.includes(file.type)) {

            error.textContent =
                "Please select a JPG, PNG or WEBP image.";

            input.value = "";
            restorePreview();

            return;
        }

        if (file.size > 2 * 1024 * 1024) {

            error.textContent =
                "Image size must not exceed 2 MB.";

            input.value = "";
            restorePreview();

            return;
        }

        releasePreview();

        objectUrl = URL.createObjectURL(file);

        preview.src = objectUrl;
        preview.hidden = false;

        defaultAvatar.hidden = true;

        removeField.value = "0";

        fileName.textContent = file.name;

    });

    removeButton.addEventListener("click", function () {

        releasePreview();

        input.value = "";

        preview.removeAttribute("src");
        preview.hidden = true;

        defaultAvatar.hidden = false;

        removeField.value = "1";

        fileName.textContent = "";
        error.textContent = "";

    });

    window.addEventListener("pagehide", releasePreview);

});