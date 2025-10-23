<script>
  $(function(){
    const orderedList = []
    let total = 0

    $('.btn-add').on('click', function(){
      const name = $(this).closest('.card-body').find('.card-title').text()
      const price = Number($(this).closest('.card-body').find('h3').text())
      const id = parseInt($(this).closest('.card-body').find('.id_product').val())

      // jika produk belum ada di daftar
      if(!orderedList.some(list => list.id === id)){
        let dataN = {'id' : id, 'name' : name, 'qty' :1, 'price' : price}
        orderedList.push(dataN)
        console.log(orderedList)

        // tambahkan baris baru ke tabel
        let order = `
        <tr data-id="${id}">
          <td>${name}</td>  
          <td class="qty">1</td>
          <td class="price">${price}</td>
        </tr>`
        $('#tbl-cart tbody').append(order)
      }

      else{
        const index = orderedList.findIndex(list => list.id === id)
        console.log(orderedList[index])
        orderedList[index].qty += 1
        orderedList[index].price = orderedList[index].qty * price
        console.log(orderedList)

        //  tambahkan bagian ini agar HTML ikut berubah
        const row = $(`#tbl-cart tbody tr[data-id="${id}"]`)
        row.find('.qty').text(orderedList[index].qty)
        row.find('.price').text(orderedList[index].price)
      }
    })
  })
</script>
