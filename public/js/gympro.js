/**
 * GymPro SaaS — JavaScript Principal
 */

document.addEventListener('DOMContentLoaded', function () {

    // =============================================
    // Sidebar Toggle
    // =============================================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
            sidebar.classList.toggle('show');
        });
    }

    // =============================================
    // POS — Punto de Venta
    // =============================================
    const cartItems = [];
    const cartContainer = document.getElementById('pos-cart-items');
    const emptyMsg = document.getElementById('pos-empty-msg');

    // Agregar item al carrito
    document.querySelectorAll('.pos-add-item').forEach(btn => {
        btn.addEventListener('click', function () {
            const item = {
                tipo: this.dataset.tipo,
                item_id: parseInt(this.dataset.id),
                descripcion: this.dataset.nombre,
                precio: parseFloat(this.dataset.precio),
                cantidad: 1,
                stock: parseInt(this.dataset.stock) || 999
            };

            // Verificar si ya existe
            const existing = cartItems.find(i => i.tipo === item.tipo && i.item_id === item.item_id);
            if (existing) {
                if (existing.tipo === 'producto' && existing.cantidad >= existing.stock) {
                    alert('No hay suficiente stock');
                    return;
                }
                existing.cantidad++;
            } else {
                cartItems.push(item);
            }

            renderCart();
        });
    });

    function renderCart() {
        if (!cartContainer) return;

        if (cartItems.length === 0) {
            cartContainer.innerHTML = '<div class="list-group-item text-center text-muted py-4"><i class="bi bi-cart-x" style="font-size: 2rem;"></i><br>Carrito vacío</div>';
            updateTotals();
            return;
        }

        let html = '';
        cartItems.forEach((item, index) => {
            html += `
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${item.descripcion}</strong><br>
                        <small class="text-muted">${item.tipo === 'membresia' ? 'Membresía' : 'Producto'} — L. ${item.precio.toFixed(2)}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-sm btn-outline-secondary pos-qty-minus" data-index="${index}">-</button>
                        <span class="badge bg-primary">${item.cantidad}</span>
                        <button class="btn btn-sm btn-outline-secondary pos-qty-plus" data-index="${index}">+</button>
                        <button class="btn btn-sm btn-outline-danger pos-remove" data-index="${index}"><i class="bi bi-trash"></i></button>
                    </div>
                </div>`;
        });

        cartContainer.innerHTML = html;

        // Event listeners para cantidad
        cartContainer.querySelectorAll('.pos-qty-minus').forEach(btn => {
            btn.addEventListener('click', function () {
                const idx = parseInt(this.dataset.index);
                if (cartItems[idx].cantidad > 1) {
                    cartItems[idx].cantidad--;
                } else {
                    cartItems.splice(idx, 1);
                }
                renderCart();
            });
        });

        cartContainer.querySelectorAll('.pos-qty-plus').forEach(btn => {
            btn.addEventListener('click', function () {
                const idx = parseInt(this.dataset.index);
                if (cartItems[idx].tipo === 'producto' && cartItems[idx].cantidad >= cartItems[idx].stock) {
                    alert('Stock insuficiente');
                    return;
                }
                cartItems[idx].cantidad++;
                renderCart();
            });
        });

        cartContainer.querySelectorAll('.pos-remove').forEach(btn => {
            btn.addEventListener('click', function () {
                cartItems.splice(parseInt(this.dataset.index), 1);
                renderCart();
            });
        });

        updateTotals();
    }

    function updateTotals() {
        let subtotal = 0;
        cartItems.forEach(item => {
            subtotal += item.precio * item.cantidad;
        });

        let descuento = 0;
        const comboSelect = document.getElementById('pos-combo');
        if (comboSelect && comboSelect.value) {
            const opt = comboSelect.selectedOptions[0];
            const tipo = opt.dataset.tipo;
            const valor = parseFloat(opt.dataset.valor) || 0;

            if (tipo === 'porcentaje') {
                descuento = subtotal * (valor / 100);
            } else if (tipo === 'monto_fijo') {
                descuento = valor;
            } else if (tipo === '2x1' && cartItems.length > 0) {
                const precios = cartItems.map(i => i.precio).sort((a, b) => a - b);
                descuento = precios[0] || 0;
            }
        }

        const impuesto = (subtotal - descuento) * 0.15;
        const total = subtotal - descuento + impuesto;

        const elSubtotal = document.getElementById('pos-subtotal');
        const elDescuento = document.getElementById('pos-descuento');
        const elImpuesto = document.getElementById('pos-impuesto');
        const elTotal = document.getElementById('pos-total');

        if (elSubtotal) elSubtotal.textContent = 'L. ' + subtotal.toFixed(2);
        if (elDescuento) elDescuento.textContent = '- L. ' + descuento.toFixed(2);
        if (elImpuesto) elImpuesto.textContent = 'L. ' + impuesto.toFixed(2);
        if (elTotal) elTotal.textContent = 'L. ' + total.toFixed(2);
    }

    // Combo change
    const comboSelect = document.getElementById('pos-combo');
    if (comboSelect) {
        comboSelect.addEventListener('change', updateTotals);
    }

    // Procesar venta
    const procesarBtn = document.getElementById('pos-procesar');
    if (procesarBtn) {
        procesarBtn.addEventListener('click', function () {
            if (cartItems.length === 0) {
                alert('El carrito está vacío.');
                return;
            }

            const csrfMeta = document.querySelector('input[name="_csrf_token"]');
            const csrf = csrfMeta ? csrfMeta.value : '';

            const formData = new FormData();
            formData.append('_csrf_token', csrf);
            formData.append('items', JSON.stringify(cartItems));
            formData.append('cliente_id', document.getElementById('pos-cliente-id')?.value || '');
            formData.append('metodo_pago', document.getElementById('pos-metodo-pago')?.value || 'efectivo');
            formData.append('combo_oferta_id', document.getElementById('pos-combo')?.value || '');

            procesarBtn.disabled = true;
            procesarBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Procesando...';

            fetch('/pos/procesar', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Venta procesada exitosamente. Total: L. ' + data.total);
                    if (data.venta_id) {
                        window.open('/pos/ticket/' + data.venta_id, '_blank');
                    }
                    // Limpiar carrito
                    cartItems.length = 0;
                    renderCart();
                    if (document.getElementById('pos-cliente-id')) {
                        document.getElementById('pos-cliente-id').value = '';
                    }
                    if (document.getElementById('pos-cliente-info')) {
                        document.getElementById('pos-cliente-info').textContent = '';
                    }
                } else {
                    alert('Error: ' + (data.error || 'Error desconocido'));
                }
            })
            .catch(err => {
                alert('Error de conexión: ' + err.message);
            })
            .finally(() => {
                procesarBtn.disabled = false;
                procesarBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Procesar Venta';
            });
        });
    }

    // =============================================
    // Búsqueda de Clientes (POS & Check-in)
    // =============================================
    function setupClientSearch(inputId, resultsId, hiddenId, infoId) {
        const input = document.getElementById(inputId);
        const results = document.getElementById(resultsId);
        const hidden = document.getElementById(hiddenId);
        const info = document.getElementById(infoId);

        if (!input) return;

        let timeout;
        input.addEventListener('input', function () {
            clearTimeout(timeout);
            const q = this.value.trim();
            if (q.length < 2) {
                if (results) results.innerHTML = '';
                return;
            }

            timeout = setTimeout(() => {
                fetch('/api/clientes/buscar?q=' + encodeURIComponent(q))
                    .then(r => r.json())
                    .then(data => {
                        if (!results) return;
                        if (data.length === 0) {
                            results.innerHTML = '<div class="list-group-item text-muted">Sin resultados</div>';
                            return;
                        }
                        results.innerHTML = data.map(c =>
                            `<button type="button" class="list-group-item list-group-item-action" data-id="${c.id}" data-name="${c.nombre} ${c.apellido}">
                                <strong>${c.nombre} ${c.apellido}</strong> <small class="text-muted">${c.identidad || ''}</small>
                            </button>`
                        ).join('');

                        results.querySelectorAll('button').forEach(btn => {
                            btn.addEventListener('click', function () {
                                if (hidden) hidden.value = this.dataset.id;
                                if (info) info.textContent = this.dataset.name;
                                input.value = this.dataset.name;
                                results.innerHTML = '';
                            });
                        });
                    });
            }, 300);
        });
    }

    setupClientSearch('pos-cliente-search', null, 'pos-cliente-id', 'pos-cliente-info');
    setupClientSearch('checkin-search', 'checkin-results', 'checkin-cliente-id', null);

    // =============================================
    // Auto-dismiss alerts after 5 seconds
    // =============================================
    document.querySelectorAll('.alert-dismissible').forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });
});
