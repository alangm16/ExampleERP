document.addEventListener("DOMContentLoaded", () => {
  const popup = document.getElementById("popupContainer");
  const overlay = document.getElementById("popupOverlay");
  const closeBtn = document.getElementById("closePopup");

  // Mostrar el popup solo si no se ha mostrado en esta sesión
  if (!sessionStorage.getItem("popupShown")) {
    if (popup && overlay) {
      popup.style.display = "flex";
      overlay.style.display = "block";
      sessionStorage.setItem("popupShown", "true");
    }
  }

  // Cerrar el popup
  if (closeBtn) {
    closeBtn.addEventListener("click", () => {
      popup.style.display = "none";
      overlay.style.display = "none";
    });
  }

  if (overlay) {
    overlay.addEventListener("click", () => {
      popup.style.display = "none";
      overlay.style.display = "none";
    });
  }
});
