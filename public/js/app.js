// ===============================
// ELEMENT
// ===============================

const imageInput = document.getElementById("image");
const preview = document.getElementById("preview");
const placeholder = document.getElementById("placeholder");
const loading = document.getElementById("loading");
const predictBtn = document.getElementById("predictBtn");

// ===============================
// IMAGE PREVIEW
// ===============================

imageInput.addEventListener("change", function () {

    const file = this.files[0];

    if (!file) return;

    // Validasi file
    if (!file.type.startsWith("image/")) {

        alert("Please select an image.");

        this.value = "";

        return;

    }

    const reader = new FileReader();

    reader.onload = function (e) {

        preview.src = e.target.result;

        preview.style.display = "block";

        placeholder.style.display = "none";

    };

    reader.readAsDataURL(file);

});

// ===============================
// SHOW LOADING
// ===============================

document.querySelector("form").addEventListener("submit", function () {

    if (imageInput.files.length === 0) {

        alert("Please select image first.");

        return false;

    }

    loading.style.display = "flex";

    predictBtn.disabled = true;

    predictBtn.innerHTML =

        `<span class="spinner-border spinner-border-sm"></span>
         Predicting...`;

});

// ===============================
// FADE ANIMATION
// ===============================

window.onload = function () {

    document.body.style.opacity = 1;

}