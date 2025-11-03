$(document).ready(function () {
  // Pastikan base_url sudah didefinisikan
  // const base_url = window.location.origin; // Contoh

  const productModal = new bootstrap.Modal(
    document.getElementById('modalProduct')
  )
  const deleteModal = new bootstrap.Modal(
    document.getElementById('modalDeleteProduct')
  )
  const productForm = $('#form-modal-products')

  // Open form in "Create" mode
  $('.btn-add-product').on('click', function () {
    $('#modalCenterTitle').text('Create Product')
    productForm[0].reset()
    $('#productId').val('')
    productForm.data('action', 'create_products')
    $('#action').val('create_products')
    $('#btn-submit').text('Save')
    productModal.show()
  })

  // Open form in "Edit" mode
  $('.btn-edit-product').on('click', function () {
    $('#modalCenterTitle').text('Edit Product')
    $('#product_code').val($(this).data('product_code'))
    $('#product_name').val($(this).data('product_name'))
    $('#price').val($(this).data('price'))
    $('#stock').val($(this).data('stock'))
    $('#category_id').val($(this).data('category_id'))
    $('#brand_id').val($(this).data('brand_id'))
    $('#productId').val($(this).data('id'))

    productForm.data('action', 'update_products') // optional (for internal use)
    $('#action').val('update_products') // this is critical for backend

    // show existing photo
    const photoPath = $(this).data('product_photo')
    if (photoPath) {
      $('#existing-product-photo')
        .attr('src', base_url + '/' + photoPath)
        .show()
    } else {
      $('#existing-product-photo').hide()
    }

    $('#btn-submit').text('Update')
    productModal.show()
  })

  // Submit form (Create/Edit)
  productForm.on('submit', function (e) {
    e.preventDefault()

    const formData = new FormData(productForm[0])
    formData.set('action', productForm.data('action'))

    $.ajax({
      url: base_url + '/crud/products.php',
      method: 'POST',
      data: formData,
      dataType: 'json',
      processData: false, // Untuk file upload
      contentType: false, // Untuk file upload
      success: function (response) {
        if (response.status === 1) {
          alert(response.messages || 'Success!')
          productModal.hide()
          location.reload()
        } else {
          console.log(formData)
          alert('Failed: ' + (response.messages || 'Unknown error'))
        }
      },
      error: function () {
        alert('An error occurred while submitting the form.')
        console.error('AJAX error:', arguments)
        console.log(formData)
      },
      complete: function () {
        $('#btn-save-product')
          .prop('disabled', false)
          .text(
            productForm.data('action') === 'create_products' ? 'Save' : 'Update'
          )
      },
    })
  })

  // Open delete confirmation modal
  $('.btn-delete-product').on('click', function () {
    const productId = $(this).data('product-id')
    $('#delete_product_id').val(productId)
    deleteModal.show()
  })

  // Submit delete form
  $('#btn-confirm-delete-product').on('click', function () {
    const productId = $('#delete_product_id').val()

    $('#btn-confirm-delete-product').prop('disabled', true).text('Deleting...')

    $.ajax({
      url: base_url + '/crud/products.php',
      method: 'POST',
      data: {
        action: 'delete_products',
        product_id: productId,
      },
      dataType: 'json',
      success: function (response) {
        if (response.status === 1) {
          alert('Product deleted successfully!')
          deleteModal.hide()
          location.reload()
        } else {
          alert('Failed to delete product: ' + response.messages)
        }
      },
      error: function () {
        alert('Error occurred while deleting the product.')
      },
      complete: function () {
        $('#btn-confirm-delete-product').prop('disabled', false).text('Delete')
      },
    })
  })
})
