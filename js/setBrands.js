$(document).ready(function () {
  const brandModal = new bootstrap.Modal(document.getElementById('brandModal'))
  const brandForm = $('#brandForm')

  // Open form in "Create" mode
  $('.btn-add-brand').on('click', function () {
    $('#brandModalLabel').text('Add Brand')
    brandForm[0].reset()
    $('#brandId').val('')
    brandForm.data('action', 'create_brands')
    $('#btn-submit-brand').text('Save')
    brandModal.show()
  })

  // Open form in "Edit" mode
  $('.btn-edit-brand').on('click', function () {
    $('#brandModalLabel').text('Edit Brand')
    $('#brandName').val($(this).data('brand_name'))
    $('#brandId').val($(this).data('brand_id'))
    brandForm.data('action', 'update_brands')
    $('#btn-submit-brand').text('Update')
    brandModal.show()
  })

  // Submit form (Create/Edit)
  brandForm.on('submit', function (e) {
    e.preventDefault()

    const brandName = $('#brandName').val().trim()

    if (brandName === '') {
      alert('Brand name cannot be empty.')
      return
    }

    const formData =
      brandForm.serialize() + '&action=' + brandForm.data('action')

    $.ajax({
      url: base_url + '/crud/brands.php',
      method: 'POST',
      data: formData,
      dataType: 'json',
      success: function (response) {
        if (response.status === 1) {
          alert(response.messages || 'Success!')
          brandModal.hide()
          location.reload()
        } else {
          alert('Failed: ' + (response.messages || 'Unknown error'))
        }
      },
      error: function () {
        alert('An error occurred while submitting the form.')
      },
    })
  })

  // Open delete confirmation modal
  $('.btn-delete-brand').on('click', function () {
    const brandId = $(this).data('brand-id')
    $('#deleteBrandId').val(brandId)
    $('#deleteBrandModal').modal('show')
  })

  // Submit delete form
  $('#deleteBrandForm').on('submit', function (e) {
    e.preventDefault()
    const brandId = $('#deleteBrandId').val()

    $.ajax({
      url: base_url + '/crud/brands.php',
      method: 'POST',
      data: {
        action: 'delete_brands',
        brand_id: brandId,
      },
      dataType: 'json',
      success: function (response) {
        if (response.status === 1) {
          alert('Brand deleted successfully!')
          $('#deleteBrandModal').modal('hide')
          location.reload()
        } else {
          alert('Failed to delete brand: ' + response.messages)
        }
      },
      error: function () {
        alert('Error occurred while deleting the brand.')
      },
    })
  })
})
