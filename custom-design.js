const clothingType = document.getElementById("clothingType");
const measurementFields = document.getElementById("measurementFields");
const customDesignForm = document.getElementById("customDesignForm");
const fabricSelect = document.getElementById("fabric");

const fabricsByType = {
    tshirt: ["Cotton", "Lycra Cotton", "Interlock", "Other"],
    shirt: ["Cotton", "Linen", "Poplin", "Other"],
    hoodie: ["Cotton", "Melton", "Fleece", "Other"],
    jacket: ["Denim", "Cotton", "Gabardine", "Other"],
    pants: ["Denim / Jeans", "Gabardine", "Cotton", "Linen", "Other"]
};

function displayFabrics(type) {
    fabricSelect.innerHTML = '<option value="">Choose fabric</option>';
    (fabricsByType[type] || []).forEach(fabric => {
        const option = document.createElement("option");
        option.value = fabric;
        option.textContent = fabric;
        fabricSelect.appendChild(option);
    });
}

const measurementsByType = {
    tshirt: [
        { id: "shoulder", label: "Shoulder Width", min: 20, max: 80 },
        { id: "chest", label: "Chest Circumference", min: 50, max: 180 },
        { id: "waist", label: "Waist Circumference", min: 40, max: 180 },
        { id: "length", label: "T-Shirt Length", min: 30, max: 120 },
        { id: "sleeve", label: "Sleeve Length", min: 10, max: 100 },
        { id: "arm", label: "Arm Circumference", min: 15, max: 80 }
    ],
    shirt: [
        { id: "shoulder", label: "Shoulder Width", min: 20, max: 80 },
        { id: "chest", label: "Chest Circumference", min: 50, max: 180 },
        { id: "waist", label: "Waist Circumference", min: 40, max: 180 },
        { id: "neck", label: "Neck Circumference", min: 25, max: 65 },
        { id: "length", label: "Shirt Length", min: 30, max: 120 },
        { id: "sleeve", label: "Sleeve Length", min: 10, max: 100 },
        { id: "arm", label: "Arm Circumference", min: 15, max: 80 }
    ],
    hoodie: [
        { id: "shoulder", label: "Shoulder Width", min: 20, max: 80 },
        { id: "chest", label: "Chest Circumference", min: 50, max: 180 },
        { id: "waist", label: "Waist Circumference", min: 40, max: 180 },
        { id: "length", label: "Hoodie Length", min: 30, max: 120 },
        { id: "sleeve", label: "Sleeve Length", min: 10, max: 100 },
        { id: "arm", label: "Arm Circumference", min: 15, max: 80 }
    ],
    jacket: [
        { id: "shoulder", label: "Shoulder Width", min: 20, max: 80 },
        { id: "chest", label: "Chest Circumference", min: 50, max: 180 },
        { id: "waist", label: "Waist Circumference", min: 40, max: 180 },
        { id: "length", label: "Jacket Length", min: 30, max: 120 },
        { id: "sleeve", label: "Sleeve Length", min: 10, max: 100 },
        { id: "arm", label: "Arm Circumference", min: 15, max: 80 }
    ],
    pants: [
        { id: "waist", label: "Waist Circumference", min: 40, max: 180 },
        { id: "hips", label: "Hip Circumference", min: 50, max: 180 },
        { id: "inseam", label: "Inside Leg Length", min: 30, max: 120 },
        { id: "outseam", label: "Outside Leg Length", min: 40, max: 150 },
        { id: "thigh", label: "Thigh Circumference", min: 25, max: 100 },
        { id: "knee", label: "Knee Circumference", min: 20, max: 80 },
        { id: "ankle", label: "Ankle Circumference", min: 15, max: 70 }
    ]
};

function displayMeasurements(type) {
    measurementFields.innerHTML = "";
    const fields = measurementsByType[type];

    if (type === "cap" || type === "tote") {
        measurementFields.innerHTML = '<p>No measurements are required for this item.</p>';
        return;
    }

    if (!fields) {
        measurementFields.innerHTML =
            '<p id="measurementMessage">Choose a clothing type to see its measurements.</p>';
        fabricSelect.innerHTML = '<option value="">Choose a clothing type first</option>';
        return;
    }

    fields.forEach(field => {
        const wrapper = document.createElement("div");
        const label = document.createElement("label");
        label.htmlFor = field.id;
        label.textContent = field.label + " (cm)";

        const input = document.createElement("input");
        input.type = "number";
        input.id = field.id;
        input.name = field.id;
        input.min = field.min;
        input.max = field.max;
        input.step = "0.5";
        input.placeholder = "Enter measurement in cm";
        input.required = true;

        wrapper.append(label, input);
        measurementFields.appendChild(wrapper);
    });
}

clothingType.addEventListener("change", function () {
    displayMeasurements(this.value);
    displayFabrics(this.value);
});

customDesignForm.addEventListener("submit", async function(event) {
    event.preventDefault();

    const type = clothingType.value;
    if (!fabricsByType[type]) {
        alert("Please choose a clothing type.");
        return;
    }
    if (!fabricSelect.value) {
        alert("Please choose a fabric type.");
        fabricSelect.focus();
        return;
    }

    const accessoryTypes = ["cap", "tote"];
    const fieldsForType = measurementsByType[type] || [];
    if (!accessoryTypes.includes(type) && fieldsForType.length === 0) {
        alert("Please choose a valid clothing type.");
        return;
    }

    const measurements = {};
    for (const field of fieldsForType) {
        const input = document.getElementById(field.id);
        const value = Number(input.value);

        if (input.value.trim() === "" || !Number.isFinite(value) ||
            value < field.min || value > field.max) {
            alert(`${field.label} must be between ${field.min} and ${field.max} cm.`);
            input.focus();
            return;
        }

        measurements[field.label] = value;
    }

    const imageInput = document.getElementById("designImage");
    const image = imageInput.files[0];

    if (image && !image.type.startsWith("image/")) {
        alert("Please upload a valid image.");
        return;
    }

    const formData = new FormData();
    formData.append("clothing_type", type);
    formData.append("color", document.getElementById("color").value);
    formData.append("size", accessoryTypes.includes(type) ? "One Size" : document.getElementById("size").value);
    formData.append("fabric", fabricSelect.value);
    formData.append("notes", document.getElementById("notes").value.trim());
    formData.append("measurements", JSON.stringify(measurements));

    if (image) {
        formData.append("designImage", image);
    }

    try {
        const response = await fetch("api/create_custom_order.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if (!result.success) {
            alert(result.message);
            return;
        }

        // Continue to customer details and payment selection for this custom order.
        window.location.href = "custom-checkout.html?custom_order_id=" +
            encodeURIComponent(result.data.custom_order_id);
    } catch (error) {
        alert("Unable to connect to the server.");
    }
});
