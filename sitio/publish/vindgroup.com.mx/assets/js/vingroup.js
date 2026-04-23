let overlay;

function bloquear_elemento(_mensaje, _color, _color_tex) {
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.style.position = 'fixed';
        overlay.style.top = '0';
        overlay.style.left = '0';
        overlay.style.width = '100%';
        overlay.style.height = '100%';
        overlay.style.backgroundColor = 'rgba(0, 0, 17, 0.5)';
        overlay.style.zIndex = '9999';
        overlay.style.display = 'flex';
        overlay.style.justifyContent = 'center';
        overlay.style.alignItems = 'center';
        document.body.appendChild(overlay);
    }

    const message = document.createElement('div');
    message.textContent = _mensaje;
    message.style.color = _color_tex;
    message.style.fontWeight = 'bold';
    overlay.appendChild(message);
}

function desbloquear_elemento() {
    if (overlay && overlay.parentNode) {
        overlay.parentNode.removeChild(overlay);
        overlay = null;
    }
}