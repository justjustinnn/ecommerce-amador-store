<script>
const alerta = document.getElementById("alerta-carrito");

// Ver si venimos de agregar un producto
const url = new URL(window.location.href);
if (url.searchParams.get("added") === "1") {
    alerta.classList.add("show");

    setTimeout(() => {
        alerta.classList.remove("show");
    }, 2500);
}
</script>
