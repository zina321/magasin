function showDetails(id) {
    const p = PRODUCTS[id];
    if (!p) return; // حماية

    const modal = document.getElementById("modal");
    const box = document.getElementById("modal-content");

    // محتوى المودال
    box.innerHTML = `
        <h2 class="modal-title">${p.name}</h2>

        <img src="${p.image}" class="modal-img">

        <p class="modal-description">${p.description}</p>

        <p class="modal-price">${p.price} DT</p>

        <form method="POST" class="modal-form">
            <input type="hidden" name="product_id" value="${id}">
            
            <label>Quantité :</label>
            <input type="number" name="qty" min="1" value="1" class="modal-qty">

            <button type="submit" name="add_to_cart" class="btn-add-modal">
                Ajouter au panier
            </button>
        </form>
    `;

    // إظهار المودال
    modal.classList.remove("hidden");
    setTimeout(() => modal.classList.add("show"), 20);
}

function closeModal() {
    const modal = document.getElementById("modal");

    modal.classList.remove("show"); // نهاية الأنيميشن

    setTimeout(() => {
        modal.classList.add("hidden"); 
    }, 200); // نفس مدة الأنيميشن
}
