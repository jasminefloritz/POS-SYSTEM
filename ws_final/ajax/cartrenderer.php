<script>
  //ajax\cartrenderer.php
  let cart = {};

  function renderCart() {
    let subtotal = 0;
    let rows = '';

    function currencyFormat(amt) {
      return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP'
      }).format(amt);
    }

    $.each(cart, function(id, item) {
      let line = item.qty * item.price;
      subtotal += line;
      rows += `
      <tr>
        <td>${item.name}</td>
        <td>
          <input type="number" min="1" value="${item.qty}"
            onchange="updateQty(${id}, this.value)">
        </td>
        <td>${currencyFormat(line)}</td>
        <td>
          <button onclick="removeItem(${id})" class="btn btn-sm btn-danger">×</button>
        </td>
      </tr>`;
    });
    let tax = subtotal * 0.12;
    let discount = subtotal * (parseFloat($('#discount').val() || 0) / 100);
    let total = (subtotal - discount) + tax;
    let payment = parseFloat($('#payment').val() || 0);
    let change = (total - payment) * -1;

    $('#cart-table tbody').html(rows);
    $('#subtotal').text(currencyFormat(subtotal));
    $('#discount').on('input', renderCart);
    $('#discount_amt').text(currencyFormat(discount));
    $('#tax').text(currencyFormat(tax));
    $('#total').text(currencyFormat(total));
    $('#payment').on('input', renderCart);
    $('#change_amt').text(currencyFormat(change));
  }

  function addToCart(id, name, price) {
    if (!cart[id]) cart[id] = {
      name,
      price,
      qty: 1
    };
    else cart[id].qty++;
    renderCart();
  }

  function updateQty(id, qty) {
    cart[id].qty = parseInt(qty);
    renderCart();
  }

  function removeItem(id) {
    delete cart[id];
    renderCart();
  }

  function checkout() {
    let payment = parseFloat($('#payment').val() || 0);
    let total = parseFloat($('#total').text().replace('₱', '').replace(',', '') || 0);
    let tax = parseFloat($('#tax').text().replace('₱', '').replace(',', '') || 0); //
    let discount = parseFloat($('#discount_amt').text().replace('₱', '').replace(',', '') || 0);
    let change = parseFloat($('#change_amt').text().replace('₱', '').replace(',', '') || 0);

    if (payment < total) {
      alert('Insufficient payment');
      return;
    }

    let checkoutData = {
      cart: cart,
      total: total,
      tax: tax,
      discount: discount,
      payment: payment,
      change: change
    };

    $.ajax({
      url: '../ajax/save_transac.php',
      method: 'POST',
      data: checkoutData,
      success: function(response) {
        let data = JSON.parse(response);
        if (data.status === 'success') {
          alert('Transaction complete!');
          cart = {};
          renderCart();
        } else {
          alert('Error during transaction: ' + data.message);
        }
      },
      error: function(xhr, status, error) {
        alert('Error during checkout: ' + error);
      }
    });
  }
</script>