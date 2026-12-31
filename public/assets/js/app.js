(() => {
  'use strict';

  const cart = new Map();
  const money = value => new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', maximumFractionDigits: 0
  }).format(value);

  const list = document.getElementById('cart-list');
  if (!list) return;

  const totalNode = document.getElementById('cart-total');
  const cartJson = document.getElementById('cart-json');
  const paidInput = document.getElementById('paid');
  const discountInput = document.getElementById('discount');

  const render = () => {
    list.innerHTML = '';
    let subtotal = 0;
    const items = [];

    cart.forEach(item => {
      subtotal += item.price * item.quantity;
      items.push({ product_id: item.id, quantity: item.quantity });
      const row = document.createElement('div');
      row.className = 'd-flex justify-content-between align-items-center border-bottom py-2 gap-2';
      const info = document.createElement('div');
      const name = document.createElement('div');
      name.className = 'fw-semibold';
      name.textContent = item.name;
      const detail = document.createElement('small');
      detail.className = 'text-muted';
      detail.textContent = `${item.quantity} × ${money(item.price)}`;
      info.append(name, detail);
      const controls = document.createElement('div');
      controls.className = 'btn-group btn-group-sm';
      [['−', -1], ['+', 1]].forEach(([label, delta]) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-outline-secondary';
        button.textContent = label;
        button.addEventListener('click', () => change(item.id, delta));
        controls.append(button);
      });
      row.append(info, controls);
      list.append(row);
    });

    if (cart.size === 0) {
      const empty = document.createElement('p');
      empty.className = 'text-muted small';
      empty.textContent = 'Pilih produk untuk memulai transaksi.';
      list.append(empty);
    }

    const discount = Math.max(0, Number(discountInput.value || 0));
    const total = Math.max(0, subtotal - discount);
    totalNode.textContent = money(total);
    cartJson.value = JSON.stringify(items);
    paidInput.min = String(total);
  };

  const change = (id, delta) => {
    const item = cart.get(id);
    if (!item) return;
    const next = item.quantity + delta;
    if (next <= 0) cart.delete(id);
    else if (next <= item.stock) item.quantity = next;
    render();
  };

  document.querySelectorAll('.product-choice').forEach(button => {
    button.addEventListener('click', () => {
      const id = Number(button.dataset.id);
      const existing = cart.get(id);
      if (existing) {
        if (existing.quantity < existing.stock) existing.quantity += 1;
      } else {
        cart.set(id, {
          id,
          name: button.dataset.name,
          price: Number(button.dataset.price),
          stock: Number(button.dataset.stock),
          quantity: 1
        });
      }
      render();
    });
  });

  discountInput.addEventListener('input', render);
  document.getElementById('checkout-form').addEventListener('submit', event => {
    if (cart.size === 0) {
      event.preventDefault();
      window.alert('Keranjang masih kosong.');
      return;
    }
    const subtotal = [...cart.values()].reduce((sum, item) => sum + item.price * item.quantity, 0);
    const total = Math.max(0, subtotal - Number(discountInput.value || 0));
    if (Number(paidInput.value) < total) {
      event.preventDefault();
      window.alert('Uang pembayaran belum mencukupi.');
    }
  });
  render();
})();
