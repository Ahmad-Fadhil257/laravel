<script>
  $(function() {
    const orderedList = []
    const submitBtn = $('#submit-order')


    const fmtRp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID')

    function refreshCartState() {
      const totalSum = orderedList.reduce((s, it) => s + Number(it.price), 0)
      $('#total-cell').text(fmtRp(totalSum))
      $('#order_payload').val(JSON.stringify({
        items: orderedList,
        total: totalSum
      }))
      submitBtn.prop('disabled', orderedList.length === 0)
    }

    submitBtn.prop('disabled', true)

    $('.btn-add').on('click', function(e) {
      e.preventDefault()
      const $card = $(this).closest('.card')
      const name = $card.find('.card-title').text().trim()
      const price = Number($card.find('.id-product').data('price'))
      const id = Number($card.find('.id-product').val())

      const existing = orderedList.find(item => item.id === id)
      if (existing) {
        existing.qty++
        existing.price = existing.qty * existing.unitPrice
        const $row = $(`#tbl-cart tbody tr[data-id="${id}"]`)
        $row.find('.qty').text(existing.qty)
        $row.find('.price').text(fmtRp(existing.price))
      } else {
        orderedList.push({ id, name, qty: 1, unitPrice: price, price })
        $('#tbl-cart tbody').append(`
          <tr data-id="${id}">
            <td>${name}</td>
            <td class="qty">1</td>
            <td class="price">${fmtRp(price)}</td>
          </tr>
        `)
      }

      refreshCartState()
    })

$('#order-form').on('submit', function(e) {
    e.preventDefault();

    if (orderedList.length === 0) {
        alert('Keranjang kosong. Tambahkan produk.');
        return;
    }

    refreshCartState();

    if (!confirm('Konfirmasi: kirim order?')) {
        return;
    }

    // Submit form secara normal - biarkan Laravel handle redirect
    this.submit();
});

  })
  </script>
