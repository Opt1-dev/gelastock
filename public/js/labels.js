/**
 * GelaStock · Genera los códigos QR de las etiquetas en el navegador.
 * Cada elemento con data-qr="CODIGO" se convierte en un QR.
 */
document.addEventListener('DOMContentLoaded', () => {
    if (typeof QRCode === 'undefined') {
        document.querySelectorAll('[data-qr]').forEach((node) => {
            node.textContent = node.dataset.qr;
        });
        return;
    }

    document.querySelectorAll('[data-qr]').forEach((node) => {
        const size = Number(node.dataset.size) || 128;
        new QRCode(node, {
            text: node.dataset.qr,
            width: size,
            height: size,
            correctLevel: QRCode.CorrectLevel.M,
        });
    });

    document.getElementById('btn-print')?.addEventListener('click', () => window.print());
});
